import { runLocalCLI as runCLI, siteOptions } from './runtime.mjs';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';
await mkdir('artifacts', { recursive: true });
await writeFile('artifacts/verification.txt', 'Verification in progress; this is not a passing report.\n');
const server = await runCLI(await siteOptions(9401));
assert.equal(server.server.address().address, '127.0.0.1', 'Test server binds loopback');
try {
  const php = await server.playground.run({ code: await readFile('scripts/verify.php', 'utf8') });
  const output = typeof php.text === 'string' ? php.text : new TextDecoder().decode(php.bytes);
  console.log(output);
  assert.ok(output.includes('ALL PHP CHECKS PASSED'), 'PHP integration checks failed');
  const results = [];
  const expected = { '/': 'KONNECT', '/work/': 'Selected work', '/services/': 'What we do', '/about/': 'One connected studio', '/contact/': 'Make contact', '/campaign/': 'Give your next', '/privacy/': 'Handled with care.', '/cookie-preferences/': 'A clear view', '/work/the-social-canvas/': 'The social canvas' };
  const details = {
    'digital-marketing': 'Audience research', 'performance-marketing': 'Conversion goals',
    'seo-organic-growth': 'Search audit', 'website-app-development': 'Visitor journeys',
    'branding-creative': 'Visual identity', 'automation-ai-solutions': 'Workflow mapping',
  };
  for (const route of ['/', '/work/', '/work/?service=graphic-design', '/services/', ...Object.keys(details).map(slug => `/services/${slug}/`), '/about/', '/contact/', '/contact/?request=call&interest=SEO', '/campaign/', '/privacy/', '/cookie-preferences/', '/work/the-social-canvas/']) {
    const response = await fetch(`http://127.0.0.1:9401${route}`);
    const body = await response.text();
    assert.equal(response.status, 200, `${route} status: ${body.slice(-1200)}`);
    assert.ok(!/Fatal error|Warning:|There has been a critical error/.test(body), `${route} PHP errors`);
    assert.ok(body.includes('<main'), `${route} main landmark`);
    assert.ok(body.includes('header-booking') && body.includes('Book a call') && body.includes('konnect-logo.webp'), `${route} shared booking header`);
    const outsideLinks = body.replace(/<a\b[^>]*>[\s\S]*?<\/a>/gi, '');
    assert.ok(!/[↗↓→↑←↘]/u.test(outsideLinks), `${route} directional icons belong to links`);
    assert.doesNotMatch(body, /<a\b[^>]*>\s*[↗↓→↑←↘]\s*<\/a>/u, `${route} no arrow-only links`);
    assert.ok(!body.includes('chapter-kicker') && !body.includes('chapter-nav'), `${route} no chapter numbering or progress rail`);
    if (expected[route]) assert.ok(body.includes(expected[route]), `${route} correct content`);
    if (route.includes('service=graphic-design')) {
      assert.ok(body.includes('Filter verification design'));
      assert.ok(!body.includes('Filter verification social') && !body.includes('Form &amp; feeling'));
    }
    const detail = route.match(/^\/services\/([^/]+)\/$/)?.[1];
    if (detail) assert.ok(body.includes(details[detail]) && body.includes('kvm-landing service-hub') && body.includes('Explore further') && body.includes('How we work') && body.includes('What we can deliver'), `${route} template and deliverables`);
    if (route.includes('request=call')) {
      assert.ok(body.includes('Request a call') && body.includes('name="request_kind" value="call"') && /<option\s+selected=['"]selected['"]>SEO/.test(body), 'Call fallback labelled and service preselected');
    }
    assert.ok(!body.includes('googletagmanager.com/gtm.js'), `${route} tracking disabled locally`);
    if (route === '/campaign/') assert.ok(!body.includes('publisher-ad'), 'Campaign has no publisher ads');
    if (route === '/') {
      assert.equal((body.match(/data-chapter="/g) || []).length, 6, 'Six semantic chapters');
      assert.equal((body.match(/<h1\b/g) || []).length, 1, 'One semantic page heading');
      assert.ok(body.includes('id="root"') && body.includes('id="konnect-fallback"'), 'Approved experience and server-rendered fallback');
      assert.ok(body.includes('/assets/pocket/brand.css') && body.includes('grail/index-qyEp212_.js'), 'Approved HTML and brand stylesheet');
      assert.match(body, /assets\/dist\/pocket-motion-[\w-]+\.js/);
      assert.match(body, /class="konnect-approved-chrome"/);
      assert.match(body, /window\.konnectLinks=/);
      assert.equal((body.match(/id="enquiry"/g) || []).length, 1, 'Public enquiry anchor is unique');
      assert.ok(body.includes('data-studio') && body.includes('data-enquiry'), 'Native chapter markup and form');
      assert.ok(!/hero-atmosphere|<iframe|brutalist-pointer/.test(body), 'No replacement hero, iframe or custom pointer');
      assert.ok(!body.includes('kvm-testimonial kvm-result') && !body.includes('id="client-results"'), 'Home excludes the client results');


    } else assert.ok(!body.includes('data-studio '), `${route} has no immersive canvas`);
    if (route === '/work/') {
      assert.ok(body.includes('class="kvm-testimonials kvm-reports" id="client-results"'), 'Approved reports appear in the Work comparison');
      assert.ok(body.includes('/assets/testimonials.css') && !body.includes('/assets/testimonials.js'), 'Static report comparison includes styles and avoids carousel scripts');
      for (const [name, clicks, impressions] of [['AS Clinic', '172', '22.7K'], ['Sparkyshop', '4.68K', '428K'], ['Dr Daniel', '6.34K', '1.15M']]) {
        const card = [...body.matchAll(/<li class="kvm-testimonial kvm-result">([\s\S]*?)<\/li>/g)].find(match => match[1].includes('<h3>' + name + '</h3>'));
        assert.ok(card && card[1].includes('<dd>' + clicks + '</dd>') && card[1].includes('<dd>' + impressions + '</dd>'), name + ' matches the source report');
      }
      assert.ok(!body.includes('View search report') && !body.includes('/assets/client-results/'), 'Work shows text results without charts or chart links');
    }
    if (route === '/services/') {
      assert.ok(body.includes('class="services-menu"') && body.includes('class="services-menu-panel"'), 'Approved Services overview structure retained');
      for (const slug of Object.keys(details)) {
        assert.ok(body.includes(`href="http://127.0.0.1:9401/services/${slug}/"`), `Services offers a dedicated link for ${slug}`);
      }
    }
    results.push(`PASS ${route}`);
  }
  for (const file of ['mark.svg', 'intro.webp', 'intro-mobile.webp', 'work.webp', 'social.webp', 'identity.webp', 'search.webp', 'lead.webp', 'process.webp', 'studio.webp', 'contact.webp']) {
    const response = await fetch(`http://127.0.0.1:9401/wp-content/themes/konnect/assets/studio/${file}`);
    assert.equal(response.status, 200, `Scene asset ${file} served`);
    assert.ok((await response.arrayBuffer()).byteLength > 100, `${file} nonempty`);
  }
  results.push('PASS Approved homepage resources plus six server-rendered chapters with native enquiry form');
  const fixture = await server.playground.run({ code: `<?php
    require '/wordpress/wp-load.php';
    $front = get_page_by_path('work', OBJECT, 'page');
    $quotes = ['quotes' => [
      ['quote' => 'Approved isolated quote.', 'name' => 'Test fixture', 'approved' => true],
      ['quote' => 'Private isolated quote.', 'name' => 'Unpublished fixture', 'approved' => false],
    ]];
    $block = '<!-- wp:konnect/testimonials ' . wp_json_encode($quotes) . ' /-->';
    $content = str_replace(kvm_client_results_block(), $block, $front->post_content);
    if ($content === $front->post_content) throw new Exception('Missing seeded testimonial block');
    $updated = wp_update_post(['ID' => $front->ID, 'post_content' => wp_slash($content)], true);
    if (is_wp_error($updated)) throw new Exception($updated->get_error_message());
    echo $front->ID;
  ` });
  assert.ok(Number(fixture.text));
  const testimonials = await (await fetch('http://127.0.0.1:9401/work/')).text();
  assert.equal((testimonials.match(/Approved isolated quote\./g) || []).length, 1, 'Approved testimonials appear once');
  assert.ok(!testimonials.includes('Private isolated quote.'));
  assert.ok(testimonials.includes('id="client-results"'), 'Edited testimonial remains on Work');
  results.push('PASS Approved testimonial is visible on Work; unapproved quote is private');
  assert.equal((await fetch('http://127.0.0.1:9401/page-that-does-not-exist/')).status, 404);
  const privateResponse = await fetch('http://127.0.0.1:9401/wp-json/wp/v2/kvm_enquiry');
  assert.equal(privateResponse.status, 404, 'Enquiries absent from REST');
  const contact = await (await fetch('http://127.0.0.1:9401/contact/')).text();
  const nonce = contact.match(/name="kvm_nonce" value="([^"]+)"/)[1];
  const submission = new FormData();
  Object.entries({ kvm_nonce: nonce, name: 'HTTP verification', email: 'http@example.test', service: 'SEO', brief: 'This is an isolated HTTP integration test enquiry.' }).forEach(([key, value]) => submission.set(key, value));
  const accepted = await fetch('http://127.0.0.1:9401/wp-json/konnect/v1/enquiries', { method: 'POST', body: submission });
  const payload = await accepted.json();
  assert.equal(accepted.status, 200);
  assert.equal(payload.success, true);
  assert.deepEqual(Object.keys(payload).sort(), ['message', 'receipt', 'redirect', 'success']);
  assert.match(payload.receipt, /^[a-z0-9]{32}$/);
  assert.equal(payload.redirect, 'http://127.0.0.1:9401/contact/thank-you/?enquiry_sent=' + payload.receipt);
  assert.ok((await (await fetch(payload.redirect)).text()).includes('Your enquiry has been received.'));
  submission.set('email', 'invalid'); submission.set('action', 'kvm_enquiry'); submission.set('return_url', 'http://127.0.0.1:9401/contact/');
  const fallback = await fetch('http://127.0.0.1:9401/wp-admin/admin-post.php', { method: 'POST', body: submission, redirect: 'manual' });
  assert.equal(fallback.status, 302);
  assert.ok(fallback.headers.get('location').includes('enquiry_state='));
  const errorPage = await (await fetch(fallback.headers.get('location'))).text();
  assert.ok(errorPage.includes('Enter a valid email address.')); assert.ok(errorPage.includes('HTTP verification'));
  results.push('PASS HTTP enquiry success, minimal payload, and no-JavaScript validation fallback');
  submission.set('email', 'http-call@example.test');
  submission.set('brief', 'This is an isolated callback request submitted without JavaScript.');
  submission.set('request_kind', 'call');
  submission.set('return_url', 'http://127.0.0.1:9401/contact/?request=call');
  const callback = await fetch('http://127.0.0.1:9401/wp-admin/admin-post.php', { method: 'POST', body: submission, redirect: 'manual' });
  assert.equal(callback.status, 302);
  assert.match(callback.headers.get('location'), /[?&]enquiry_sent=[a-z0-9]{32}#enquiry$/);
  const callbackPage = await (await fetch(callback.headers.get('location'))).text();
  assert.ok(callbackPage.includes('Your call request has been received.'));
  const unsubmitted = await (await fetch('http://127.0.0.1:9401/contact/?request=call&enquiry_sent=1')).text();
  assert.ok(!unsubmitted.includes('Your call request has been received.'));
  results.push('PASS No-JavaScript callback confirms only with a receipt after storage');
  await mkdir('artifacts', { recursive: true });
  await writeFile('artifacts/verification.txt', `${output}\n${results.join('\n')}\nPASS 404 and private enquiry API\n`);
  console.log(results.join('\n')); console.log('ALL HTTP CHECKS PASSED');
} catch (error) {
  if (error.response?.bytes) console.error(new TextDecoder().decode(Uint8Array.from(Object.values(error.response.bytes))));
  throw new Error(error.message);
} finally { await server[Symbol.asyncDispose](); }
const productionOptions = await siteOptions(9401);
productionOptions.blueprint.steps[0].consts.WP_ENVIRONMENT_TYPE = 'production';
const production = await runCLI(productionOptions);
try {
  const php = await production.playground.run({ code: await readFile('scripts/verify-production.php', 'utf8') });
  const output = typeof php.text === 'string' ? php.text : new TextDecoder().decode(php.bytes);
  console.log(output);
  assert.ok(output.includes('ALL PRODUCTION CHECKS PASSED'));
  const demo = await fetch('http://127.0.0.1:9401/work/the-social-canvas/');
  assert.equal(demo.status, 404, 'Production demo inaccessible');
  const legacyDemo = await fetch('http://127.0.0.1:9401/project/the-social-canvas/');
  assert.equal(legacyDemo.status, 404, 'Production demo inaccessible via legacy URL');
  const { appendFile } = await import('node:fs/promises');
  await appendFile('artifacts/verification.txt', `\n${output}\nPASS production demo URL returns 404\n`);
} finally { await production[Symbol.asyncDispose](); }
