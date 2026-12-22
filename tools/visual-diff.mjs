// Pixel diff: reference design vs the WordPress page, at several widths.
// Usage: node visual-diff.mjs <wordpress-url> [reference-file-or-url]
//   e.g. node visual-diff.mjs https://staging.maltavisions.com/ ../reference/landing-page-standalone.html
// Writes tools/out/<width>-{ref,wp,diff}.png and prints the mismatch per width. Run it logged OUT of WordPress.
import { chromium } from 'playwright';
import { PNG } from 'pngjs';
import pixelmatch from 'pixelmatch';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const wpUrl = process.argv[2];
if (!wpUrl) { console.error('Usage: node visual-diff.mjs <wordpress-url> [reference]'); process.exit(1); }
const refArg = process.argv[3] || path.join(here, '../reference/landing-page-standalone.html');
const refUrl = /^https?:/.test(refArg) ? refArg : pathToFileURL(path.resolve(refArg)).href;
const widths = (process.env.WIDTHS || '1440,1024,768,390').split(',').map(Number);
const out = path.join(here, 'out');
fs.mkdirSync(out, { recursive: true });

const browser = await chromium.launch({ args: ['--hide-scrollbars'] });
async function shot(url, width, file) {
  const ctx = await browser.newContext({ viewport: { width, height: 900 }, reducedMotion: 'reduce', deviceScaleFactor: 1 });
  const page = await ctx.newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  // load every image, then settle
  await page.evaluate(async () => { for (const img of document.images) { img.loading = 'eager'; if (!img.complete) await new Promise(r => { img.onload = img.onerror = r; }); try { await img.decode(); } catch (e) {} } });
  await page.waitForTimeout(400);
  await page.screenshot({ path: file, fullPage: true });
  await ctx.close();
}
let worst = 0;
for (const w of widths) {
  const a = path.join(out, `${w}-ref.png`), b = path.join(out, `${w}-wp.png`);
  await shot(refUrl, w, a); await shot(wpUrl, w, b);
  const A = PNG.sync.read(fs.readFileSync(a)), B = PNG.sync.read(fs.readFileSync(b));
  const W = Math.max(A.width, B.width), H = Math.max(A.height, B.height);
  const pad = (img) => { const p = new PNG({ width: W, height: H }); p.data.fill(255); PNG.bitblt(img, p, 0, 0, img.width, img.height, 0, 0); return p; };
  const pa = pad(A), pb = pad(B), diff = new PNG({ width: W, height: H });
  const n = pixelmatch(pa.data, pb.data, diff.data, W, H, { threshold: 0.1 });
  fs.writeFileSync(path.join(out, `${w}-diff.png`), PNG.sync.write(diff));
  const pct = (100 * n / (W * H));
  worst = Math.max(worst, pct);
  console.log(`${String(w).padStart(5)}px  height ref ${A.height} / wp ${B.height}  mismatch ${pct.toFixed(3)}%  (${n} px)`);
}
await browser.close();
process.exit(worst > 0.05 ? 1 : 0);
