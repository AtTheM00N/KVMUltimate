import { readFile, writeFile, mkdir, readdir } from 'node:fs/promises';
import { createHash } from 'node:crypto';
import opentype from 'opentype.js';
import sharp from 'sharp';
import palette from '../design-source/palette.json' with { type: 'json' };
import { kvmHalf, kvmStripe, kvmBackStripe } from '../src/kvm-monogram.js';

// Original flat typographic artwork. Outlined type renders consistently without
// installing a system font. These are Konnect studies, never client evidence.
const fontBytes = await readFile('design-source/fonts/BespokeStencil.ttf');
const font = opentype.parse(fontBytes.buffer.slice(fontBytes.byteOffset, fontBytes.byteOffset + fontBytes.byteLength));
const source = 'design-source/artwork';
const output = 'wp-content/themes/konnect/assets/studio';
await mkdir(source, { recursive: true });
const { black: ink, red, white, graphite } = palette;
const rect = (x,y,w,h,fill) => `<rect x="${x}" y="${y}" width="${w}" height="${h}" fill="${fill}"/>`;
function word(value, x, baseline, width, fill, rotation = 0) {
  const size = width / font.getAdvanceWidth(value, 1);
  const path = font.getPath(value, x, baseline, size).toPathData(2);
  return `<path d="${path}" fill="${fill}"${rotation ? ` transform="rotate(${rotation} ${x} ${baseline})"` : ''}/>`;
}
function monogram(front) {
  const half = `<path d="${kvmHalf.outline}" fill="${white}"/><path d="${kvmHalf.inlay}" fill="${front ? graphite : palette.darkGraphite}"/>`;
  return `<path d="${front ? kvmStripe : kvmBackStripe}" fill="${front ? red : ink}" opacity="${front ? 1 : .25}"/>
    ${half}<g transform="rotate(180 72 51)">${half}</g>`;
}
function cardSvg(front) {
  const frame = '<rect x="12" y="12" width="321" height="466" rx="8"/>';
  return `<svg xmlns="http://www.w3.org/2000/svg" width="690" height="980" viewBox="0 0 345 490">
  <rect width="345" height="490" rx="14" fill="${front ? ink : red}"/>
  <g fill="none" stroke="${front ? graphite : white}" stroke-opacity="${front ? 1 : .22}">${frame}</g>
  <clipPath id="frame">${frame}</clipPath>
  <g clip-path="url(#frame)"><g transform="translate(172.5 245) scale(${front ? 11/6 : 1.4}) translate(-72 -51)">
    ${monogram(front)}
  </g></g>
</svg>`;
}
const compositions = {
  intro: rect(0,0,1920,1200,ink) + word('K',620,1450,1250,graphite) + rect(-80,840,2200,210,red),
  work: rect(0,0,1920,1200,red) + word('MAKE',90,530,1640,ink) + word('A MARK',90,1070,1750,white),
  social: rect(0,0,1920,1200,white) + rect(1070,0,850,1200,red) + word('GOOD',80,510,1730,ink) + word('COMPANY',80,1010,1730,ink),
  identity: `<g transform="translate(960 600) scale(11) translate(-72 -51)">${monogram(true)}</g>`,
  search: rect(0,0,1920,620,graphite) + word('BE',90,520,740,white) + word('FOUND.',80,1080,1780,red),
  lead: rect(0,0,1920,1200,red) + word('LET’S',95,530,1650,white) + word('TALK.',90,1090,1660,ink),
  process: rect(0,0,1920,1200,white) + word('KONNECT',-220,750,2360,ink,-12) + rect(0,1000,1920,200,red),
  studio: rect(0,0,1920,1200,ink) + word('ONE',90,540,1300,red) + word('STUDIO.',90,1100,1740,white),
  contact: rect(0,0,1920,1200,red) + word('HELLO.',-160,850,2280,ink),
};
const wrap = content => `<svg xmlns="http://www.w3.org/2000/svg" width="1024" height="1024" viewBox="0 0 1920 1920">${rect(0,0,1920,1920,ink)}<g transform="translate(0 360)">${content}</g></svg>`;
const files=[];
async function record(file, bytes) {
  await writeFile(`${output}/${file}`,bytes);
  files.push({file,bytes:bytes.length,sha256:createHash('sha256').update(bytes).digest('hex')});
}
for (const [name, content] of Object.entries(compositions)) {
  for (const portrait of [false,...(['intro','work','process','studio','contact'].includes(name) ? [true] : [])]) {
    const filename=name+(portrait ? '-mobile' : '');
    const svg=wrap(content,portrait);
    await writeFile(`${source}/${filename}.svg`,svg);
    await record(`${filename}.svg`,Buffer.from(svg));
    await record(`${filename}.webp`,await sharp(Buffer.from(svg)).webp({lossless:true,effort:5}).toBuffer());
  }
}
for (const side of ['front', 'back']) {
  const file = `kvm-card-${side}.svg`;
  const bytes = Buffer.from(cardSvg(side === 'front'));
  await writeFile(`${source}/${file}`, bytes);
  await record(file, bytes);
}
await record('mark.svg',await readFile(`${output}/mark.svg`));
await writeFile(`${output}/manifest.json`,JSON.stringify({version:7,kind:'2d-artwork',posterCount:6,totalBytes:files.reduce((sum,f)=>sum+f.bytes,0),files},null,2));
console.log(`Created ${files.length} flat artwork assets (${files.reduce((sum,f)=>sum+f.bytes,0)} bytes).`);
