/**
 * Recompress oversized WebP images for faster page loads.
 * Skips logos and favicons. Does not convert PNG logos.
 */
const sharp = require('sharp');
const fs = require('fs');
const path = require('path');

const ROOT = path.resolve(__dirname, '..');
const IMAGES = path.join(ROOT, 'assets', 'images');
const SKIP = /^(logo|favicon|apple-touch)/i;
const MAX_WIDTH = 1920;
const MAX_HEIGHT = 1920;
const QUALITY = 72;
const MIN_BYTES = 180 * 1024; // only touch files larger than ~180KB

async function walk(dir, out = []) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) await walk(full, out);
    else if (/\.webp$/i.test(entry.name) && !SKIP.test(entry.name)) out.push(full);
  }
  return out;
}

async function compressOne(file) {
  const stat = fs.statSync(file);
  if (stat.size < MIN_BYTES) return null;

  const meta = await sharp(file).metadata();
  const w = meta.width || 0;
  const h = meta.height || 0;
  const needsResize = w > MAX_WIDTH || h > MAX_HEIGHT;

  let pipeline = sharp(file);
  if (needsResize) {
    pipeline = pipeline.resize({
      width: MAX_WIDTH,
      height: MAX_HEIGHT,
      fit: 'inside',
      withoutEnlargement: true,
    });
  }

  const before = stat.size;
  const buffer = await pipeline.webp({ quality: QUALITY, effort: 5 }).toBuffer();
  if (buffer.length < before * 0.97) {
    fs.writeFileSync(file, buffer);
    return { file, before, after: buffer.length };
  }
  return null;
}

(async () => {
  const files = await walk(IMAGES);
  let saved = 0;
  let count = 0;
  for (const file of files) {
    try {
      const result = await compressOne(file);
      if (result) {
        count++;
        const delta = result.before - result.after;
        saved += delta;
        console.log(
          `OK ${path.relative(ROOT, result.file)} ${(result.before / 1024).toFixed(0)}KB -> ${(result.after / 1024).toFixed(0)}KB`
        );
      }
    } catch (err) {
      console.error(`FAIL ${file}: ${err.message}`);
    }
  }
  console.log(`Done. Compressed ${count} files, saved ${(saved / 1024 / 1024).toFixed(2)} MB`);
})();
