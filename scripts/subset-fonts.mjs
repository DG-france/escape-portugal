// Writes trimmed copies of the @fontsource files into resources/fonts (what app.css loads), keeping the full latin
// character set but only the weights the site uses, the default OpenType features (kern, liga...) and no hinting.
// Weights were measured on every public page (Lighthouse audit 2026-12-17, docs/reference/SEO_CHECKLIST.md).
// Run from the project root after updating a @fontsource package or using a new weight: node scripts/subset-fonts.mjs, then npm run build.
import subsetFont from 'subset-font'; import fs from 'node:fs'; import path from 'node:path';
const NM = 'node_modules/', OUT = 'resources/fonts'; fs.mkdirSync(OUT, { recursive: true });
// the fontsource "latin" unicode-range, so every character the original files cover is kept
const R = [[0x0,0xFF],[0x131,0x131],[0x152,0x153],[0x2BB,0x2BC],[0x2C6,0x2C6],[0x2DA,0x2DA],[0x2DC,0x2DC],[0x304,0x304],[0x308,0x308],[0x329,0x329],[0x2000,0x206F],[0x20AC,0x20AC],[0x2122,0x2122],[0x2191,0x2191],[0x2193,0x2193],[0x2212,0x2212],[0x2215,0x2215],[0xFEFF,0xFEFF],[0xFFFD,0xFFFD]];
let text = ''; for (const [a, b] of R) for (let c = a; c <= b; c++) text += String.fromCodePoint(c);
const F = [
  ['@fontsource-variable/fraunces/files/fraunces-latin-wght-normal.woff2', 'fraunces-latin-wght-normal.woff2', { wght: { min: 400, max: 800 } }],
  ['@fontsource-variable/fraunces/files/fraunces-latin-wght-italic.woff2', 'fraunces-latin-400-italic.woff2', { wght: 400 }],
  ['@fontsource-variable/playfair-display/files/playfair-display-latin-wght-normal.woff2', 'playfair-display-latin-wght-normal.woff2', { wght: { min: 400, max: 800 } }],
  ['@fontsource-variable/montserrat/files/montserrat-latin-wght-normal.woff2', 'montserrat-latin-wght-normal.woff2', { wght: { min: 300, max: 700 } }],
  ['@fontsource-variable/inter/files/inter-latin-wght-normal.woff2', 'inter-latin-wght-normal.woff2', { wght: { min: 400, max: 700 } }],
  ['@fontsource/ibm-plex-sans/files/ibm-plex-sans-latin-400-normal.woff2', 'ibm-plex-sans-latin-400-normal.woff2', null],
  ['@fontsource/ibm-plex-sans/files/ibm-plex-sans-latin-500-normal.woff2', 'ibm-plex-sans-latin-500-normal.woff2', null],
  ['@fontsource/ibm-plex-sans/files/ibm-plex-sans-latin-600-normal.woff2', 'ibm-plex-sans-latin-600-normal.woff2', null],
  ['@fontsource/ibm-plex-mono/files/ibm-plex-mono-latin-400-normal.woff2', 'ibm-plex-mono-latin-400-normal.woff2', null],
];
let a = 0, b = 0;
for (const [src, dst, axes] of F) {
  const buf = fs.readFileSync(NM + src);
  const out = await subsetFont(buf, text, { targetFormat: 'woff2', noHinting: true, ...(axes ? { variationAxes: axes } : {}) });
  fs.writeFileSync(path.join(OUT, dst), out); a += buf.length; b += out.length;
  console.log(dst.padEnd(44), (buf.length / 1024).toFixed(1) + ' KB ->', (out.length / 1024).toFixed(1) + ' KB');
}
console.log('total', (a / 1024).toFixed(0), '->', (b / 1024).toFixed(0), 'KB');
