// Screenshots every style block of every demo widget page, for the docs.
//   node features/demo-site/docs-shots.mjs                 all widgets in the catalog
//   node features/demo-site/docs-shots.mjs team post-grid   only these
// Writes <uploads>/rd-docs/<widget>/<n>.webp (n = style number, 1-based). Re-run after rebuilding a widget page.
import { createRequire } from 'module';
import { execFileSync } from 'child_process';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const here = path.dirname(fileURLToPath(import.meta.url));
const require = createRequire(path.join(here, '../../package.json'));
const puppeteer = require('puppeteer-core');

const site = process.env.RD_URL || 'http://test-hpy.local';
const out = process.env.RD_SHOTS || path.join(process.env.HOME, 'Local Sites/test-hpy/app/public/wp-content/uploads/rd-docs');
let only = process.argv.slice(2);
if (!only.length) {
  only = execFileSync(path.join(here, 'wpt'), ['eval', 'echo implode("\\n", array_keys(get_option("rd_catalog")));'], { encoding: 'utf8' }).trim().split('\n');
}

const browser = await puppeteer.launch({
  executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
  headless: 'new',
  args: ['--hide-scrollbars'],
});
const page = await browser.newPage();
await page.setViewport({ width: 1280, height: 900, deviceScaleFactor: 1 });
await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
const wait = (ms) => new Promise((r) => setTimeout(r, ms));

let done = 0;
for (const short of only) {
  try {
    await page.goto(`${site}/widgets/${short}/`, { waitUntil: 'networkidle2', timeout: 60000 });
    // Pinned or fixed widgets (popups, sticky video, side carts) would land in other shots.
    await page.addStyleTag({ content: '.rd-copy, .rd-site-header, header.raw-addons-header-builder { display: none !important; }' });
    const stages = await page.$$('.rd-stage');
    fs.mkdirSync(path.join(out, short), { recursive: true });
    for (const [i, el] of stages.entries()) {
      await el.evaluate((n) => n.scrollIntoView({ block: 'center' }));
      await wait(900); // lazy images, entrance animations, sliders settling
      const box = await el.boundingBox();
      if (!box || box.height < 8) continue;
      await el.screenshot({ path: path.join(out, short, `${i + 1}.webp`), type: 'webp', quality: 78 });
    }
    done++;
    console.log(`${short}: ${stages.length}`);
  } catch (e) {
    console.log(`${short}: ERROR ${e.message.split('\n')[0]}`);
  }
}
await browser.close();
console.log(`done ${done}/${only.length}`);
