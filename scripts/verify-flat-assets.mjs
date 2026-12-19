import assert from 'node:assert/strict';
import { readFile, readdir, writeFile, mkdir } from 'node:fs/promises';
import { createHash } from 'node:crypto';
import { gzipSync } from 'node:zlib';
import sharp from 'sharp';
const base='wp-content/themes/konnect/assets';
const report=[];
const pass=message=>{report.push(`PASS ${message}`);console.log(report.at(-1));};
const manifest=JSON.parse(await readFile(`${base}/studio/manifest.json`,'utf8'));
assert.equal(manifest.kind,'2d-artwork'); assert.equal(manifest.posterCount,6);
for(const file of manifest.files){
  const bytes=await readFile(`${base}/studio/${file.file}`);
  assert.equal(bytes.length,file.bytes); assert.equal(createHash('sha256').update(bytes).digest('hex'),file.sha256);
  if(file.file.endsWith('.webp')){const meta=await sharp(bytes).metadata();assert.equal(meta.width,1024);assert.equal(meta.height,1024);}
  if(file.file.endsWith('.svg'))assert.ok(!/<script|onload=|https?:\/\//.test(bytes.toString().replace('http://www.w3.org/2000/svg','')));
}
assert.ok(manifest.totalBytes<500000);
pass(`2D artwork hashes, dimensions and budget (${manifest.totalBytes} bytes)`);
const theme=JSON.parse(await readFile('wp-content/themes/konnect/theme.json','utf8'));
const brand = JSON.parse(await readFile('design-source/palette.json', 'utf8'));
assert.equal(brand.red, '#9f0808');
for (const slug of ['scarlet', 'action', 'deep-red']) {
  assert.equal(theme.settings.color.palette.find(color => color.slug === slug)?.color, brand.red, slug);
}
const paletteCss = await readFile(`${base}/palette.css`, 'utf8');
assert.ok(paletteCss.includes('--kvm-red: ' + brand.red + ';'));
for (const name of ['kvm-card-front.svg','kvm-card-back.svg','kvm-emblem.svg']) {
  assert.ok((await readFile(`${base}/studio/${name}`, 'utf8')).includes(brand.red), name);
}
pass('WordPress, website palette and KVM cards share #9f0808');
assert.deepEqual(theme.settings.typography.fontFamilies.map(font=>font.name),['Clash Grotesk','General Sans','Bespoke Stencil']);
for(const name of ['bespoke-stencil','clash-grotesk','general-sans'])assert.ok((await readFile(`${base}/fonts/${name}.woff2`)).length>10000);
pass('Self-hosted fonts and Gutenberg typography agree');
const build=JSON.parse(await readFile(`${base}/dist/.vite/manifest.json`,'utf8'));
assert.ok(build['src/main.js'].dynamicImports.includes('src/scroll.js'));
assert.ok(build['src/pocket-motion.js'].isEntry, 'Approved home motion entry exists');
assert.ok(build['src/pocket-motion.js'].dynamicImports.includes('src/flex-carousel.js'), 'Approved Flex Carousel loads on demand');
let total=0;
for(const entry of Object.values(build)){
 const bytes=await readFile(`${base}/dist/${entry.file}`); total+=gzipSync(bytes).length;
 assert.ok(!/WebGLRenderer|GLTFLoader|KTX2Loader|three\/addons|studio\.glb|\.wasm/.test(bytes.toString()));
}
assert.ok(total<80000);
assert.ok(!manifest.files.some(({file})=>/\.glb$|\.ktx2$|shots\.json/.test(file)));
pass(`Approved card motion and static fallback build entries verified (${total} bytes combined gzip)`);
const logo = await readFile(`${base}/konnect-logo.webp`);
assert.equal((await sharp(logo).metadata()).width, 144);
assert.ok(logo.length < 16000);
const pocket = `${base}/pocket`;
const document = await readFile(`${pocket}/document.html`, 'utf8');
assert.match(document, /grail\/index-qyEp212_\.js/);
assert.match(document, /KONNECT_CHROME/);
assert.match(document, /KONNECT_TESTIMONIALS/);
assert.match(document, /id="konnect-phone-layout" rel="stylesheet" media="\(max-width: 768px\), [^"]*\(pointer: coarse\)" href="[^"]+mobile-home\.css"/);
assert.match(document, /matchMedia\(document\.getElementById\('konnect-phone-layout'\)\.media\)\.matches[^{}]+\{\s+window\.konnectStatic = true;\s+await import\('[^']+mobile-home\.js'\);\s+return;/);
for (const file of ['mobile-home.js', 'mobile-deck.js', 'mobile-home.css']) {
  assert.equal(await readFile(`${pocket}/${file}`, 'utf8'), await readFile(`src/${file}`, 'utf8'), `Phone source matches ${file}`);
}
pass('Phone-only stylesheet and entry point use the same media query and ship with the deck');
const packagePath = `${pocket}/landing-pages/aura-2026-10-20-assets/pocket`;
const pack = JSON.parse((await readFile(`${packagePath}/package.js`, 'utf8')).replace(/^export default /, '').replace(/;\s*$/, ''));
assert.doesNotMatch(pack.css, /cursor\s*:\s*none\b/);
for (const pathname of new Set(Object.values(pack.modules))) {
  assert.match(pathname, /^\/wp-content\/themes\/konnect\/assets\//, 'Approved module is local');
  assert.ok((await readFile(pathname.slice(1))).byteLength > 0);
}
const content = await readFile(`${packagePath}/modules/pocket-content.js`, 'utf8');
for (const file of ['pocket-card-art.js', 'kvm-monogram.js']) {
  assert.equal(await readFile(`${packagePath}/modules/${file}`, 'utf8'), await readFile(`src/${file}`, 'utf8'), `Bundled card source matches ${file}`);
}
const cards = ['front', 'back'].map(side => `/${base}/studio/kvm-card-${side}.svg`);
for (const card of cards) {
  const {width,height} = await sharp(card.slice(1)).metadata();
  assert.equal(width / height, 345 / 490);
}
for (const hero of ['knight','ranger','mage','bard','rogue','paladin']) {
  assert.ok(cards.includes(pack.assets['/heroes/' + hero + '.webp']));
}
assert.match(content, /cardFan\(h\)/);
assert.match(content, /src:cardArt\(front\)/);
pass('KVM front and back artwork, mobile deck and contact fan verified');
assert.match(content, /konnectLinks\?\.booking/);
assert.match(content, /konnectLinks\?\.serviceCards/);
pass('Approved hero, logo, native cursor and booking links are built and self-hosted');
await mkdir('artifacts',{recursive:true});
await writeFile('artifacts/asset-verification.txt',report.join('\n')+'\n');
