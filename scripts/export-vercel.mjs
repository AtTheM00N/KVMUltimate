import assert from 'node:assert/strict';
import { cp, mkdir, mkdtemp, readFile, realpath, rename, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { runLocalCLI, siteOptions } from './runtime.mjs';

const workspace = await realpath(process.cwd());
const destination = path.join(workspace, 'dist');
const backups = path.join(workspace, '.backups');
await mkdir(backups, { recursive: true });
assert.equal(await realpath(backups), backups, 'Export backups must resolve inside the workspace');
const run = await mkdtemp(path.join(backups, 'static-export-'));
const output = path.join(run, 'build');
const options = await siteOptions(0);
Object.assign(options.blueprint.steps[0].consts, {
  WP_ENVIRONMENT_TYPE: 'production',
  KVM_STATIC_PREVIEW: true,
  WP_DEBUG: false,
  WP_DEBUG_LOG: false,
});
// The static build has no WordPress database at runtime. Supply the studio's
// approved public scheduler at build time to give every booking link a destination.
if (process.env.KVM_BOOKING_URL) {
  const scheduler = new URL(process.env.KVM_BOOKING_URL);
  assert.ok(scheduler.protocol === 'https:' && !scheduler.username && !scheduler.password, 'Use a public HTTPS scheduling URL');
  const value = Buffer.from(scheduler.href).toString('base64');
  options.blueprint.steps.push({ step: 'runPHP', code: "<?php require '/wordpress/wp-load.php'; update_option('kvm_booking_url', base64_decode('" + value + "'));" });
}
const server = await runLocalCLI(options);
const origin = `http://127.0.0.1:${server.server.address().port}`;

const unavailable = '<p>This is a design preview. Call requests and enquiries are available on the WordPress site.</p>';
function prepareHtml(html) {
  return html.replaceAll(origin, '')
    .replaceAll(origin.replaceAll('/', '\\/'), '')
    .replace(/<link\b[^>]*\brel=["']dns-prefetch["'][^>]*href=["']\/\/127\.0\.0\.1["'][^>]*>/gi, '')
    .replace(/<form\b[^>]*\bdata-enquiry\b[^>]*>[\s\S]*?<\/form>/gi, unavailable)
    .replace(/<link\b[^>]*\brel=["'](?:https:\/\/api\.w\.org\/|alternate|EditURI|wlwmanifest|shortlink)["'][^>]*>/gi, '');
}

async function moveDirectory(source, target) {
  for (let attempt = 0; ; attempt++) {
    try {
      await rename(source, target);
      return;
    } catch (error) {
      if (attempt >= 8 || !['EPERM', 'EBUSY', 'EACCES'].includes(error.code)) throw error;
      await new Promise(resolve => setTimeout(resolve, 250 * (attempt + 1)));
    }
  }
}

async function save(file, contents) {
  const destination = path.join(output, file);
  await mkdir(path.dirname(destination), { recursive: true });
  await writeFile(destination, contents);
}

try {
  const coreAssets = new Set();
  const catalog = await server.playground.run({ code: `<?php
    require '/wordpress/wp-load.php';
    $pages = get_posts(['post_type' => ['page','post','kvm_project'], 'post_status' => 'publish',
        'has_password' => false, 'posts_per_page' => -1, 'orderby' => 'ID', 'order' => 'ASC']);
    echo wp_json_encode(array_map(static fn($page) => wp_parse_url(get_permalink($page), PHP_URL_PATH), $pages));` });
  const pages = [...new Set(['/', ...JSON.parse(catalog.text), '/missing-page/'])];
  for (const route of pages) {
    const response = await fetch(origin + route);
    const missing = route === '/missing-page/';
    assert.equal(response.status, missing ? 404 : 200, `Export ${route}`);
    const html = prepareHtml(await response.text());
    assert.ok(html.includes('<main'), `${route} rendered without its main content`);
    assert.ok(!html.includes('127.0.0.1'), `${route} contains a local URL`);
    assert.doesNotMatch(html, /<form\b[^>]*\bdata-enquiry\b/i, 'Static pages must not submit enquiries');
    if (route === '/') {
      assert.match(html, /<main\b[^>]*\bid="root"/, 'Export includes the approved interactive homepage');
      assert.match(html, /grail\/index-qyEp212_\.js/, 'Export loads the approved Pocket bootstrap');
      assert.match(html, /\bid="konnect-fallback"/, 'Export retains the static WordPress fallback');
      assert.match(html, /\bkonnect-approved-chrome\b/, 'Export includes the booking header');
      assert.doesNotMatch(html, /brutalist-pointer\./, 'Export uses the normal cursor');
    }
    for (const match of html.replaceAll('\\/', '/').matchAll(/\/wp-includes\/[\w./-]+\.(?:js|css|png|svg|gif|woff2)\b/g)) {
      coreAssets.add(match[0]);
    }
    await save(missing ? '404.html' : `${route.slice(1)}index.html`, html);
  }

  for (const asset of coreAssets) {
    const response = await fetch(origin + asset);
    if (!response.ok) continue; // WordPress also names inline styles in source comments.
    await save(asset.slice(1), Buffer.from(await response.arrayBuffer()));
  }
  const theme = 'wp-content/themes/konnect/assets';
  const manifest = JSON.parse(await readFile(path.join(theme, 'dist/.vite/manifest.json'), 'utf8'));
  const bundles = new Set();
  function includeBundle(key) {
    const entry = manifest[key];
    if (!entry || bundles.has(entry.file)) return;
    for (const file of [entry.file, ...(entry.css || []), ...(entry.assets || [])]) bundles.add(file);
    for (const dependency of [...(entry.imports || []), ...(entry.dynamicImports || [])]) includeBundle(dependency);
  }
  assert.ok(manifest['src/pocket-motion.js']?.isEntry, 'Build the approved homepage before exporting');
  includeBundle('src/main.js');
  includeBundle('src/pocket-motion.js');
  await cp(theme, path.join(output, theme), {
    recursive: true,
    filter: source => {
      const relative = path.relative(theme, source).replaceAll(path.sep, '/');
      if (relative.startsWith('dist/')) return bundles.has(relative.slice('dist/'.length));
      return !/^vendor(?:\/|$)|^(?:brutalist-pointer\.|experience\.css$)|(?:\.glb|\.ktx2|\/desk-light\.png|\/shots\.json|\/pocket-quest\.html)$/i.test(relative);
    },
  });
  const bridge = 'wp-content/plugins/konnect-site/service-links.js';
  await save(bridge, await readFile(bridge));
  await save('robots.txt', 'User-agent: *\nDisallow: /\n');

  // Replace the complete output so files from prior previews cannot carry forward.
  const existing = await realpath(destination).catch(error => {
    if (error.code === 'ENOENT') return null;
    throw error;
  });
  const previous = path.join(run, 'previous-dist');
  if (existing) {
    assert.equal(existing, destination, 'Existing dist must resolve inside the workspace');
    await moveDirectory(destination, previous);
  }
  try {
    await moveDirectory(output, destination);
  } catch (error) {
    if (existing) await moveDirectory(previous, destination);
    throw error;
  }
  console.log(`Exported ${pages.length - 1} pages, a 404 page and their assets to dist/`);
  if (existing) console.log(`Previous export preserved at ${path.relative(workspace, previous)}`);
} finally {
  await server[Symbol.asyncDispose]();
}
