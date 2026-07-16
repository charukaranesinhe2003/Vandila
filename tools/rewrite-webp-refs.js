/**
 * Rewrite image references from .jpg/.jpeg/.png to .webp when the WebP file exists.
 * Skips logos, favicons, and apple-touch icons.
 */
const fs = require('fs');
const path = require('path');

const ROOT = path.resolve(__dirname, '..');
const SKIP_NAME = /(logo|favicon|apple-touch)/i;
const TARGET_EXTS = new Set(['.php', '.css', '.js', '.html']);
const SKIP_DIRS = new Set(['node_modules', '.git', 'vendor', 'tools']);

function walk(dir, out = []) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    if (SKIP_DIRS.has(entry.name)) continue;
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) walk(full, out);
    else if (TARGET_EXTS.has(path.extname(entry.name).toLowerCase())) out.push(full);
  }
  return out;
}

function webpExists(relPath) {
  const normalized = relPath.replace(/\\/g, '/').replace(/^\.\//, '');
  const abs = path.join(ROOT, normalized);
  return fs.existsSync(abs);
}

function rewrite(content) {
  return content.replace(
    /((?:assets\/images\/|uploads\/)[A-Za-z0-9_\-\/.]+?)\.(jpg|jpeg|png)\b/gi,
    (match, base, ext) => {
      if (SKIP_NAME.test(match)) return match;
      const webpRel = `${base}.webp`;
      if (webpExists(webpRel)) return webpRel;
      // Also try without leading path quirks
      return match;
    }
  );
}

const files = walk(ROOT);
let changed = 0;
for (const file of files) {
  const before = fs.readFileSync(file, 'utf8');
  const after = rewrite(before);
  if (after !== before) {
    fs.writeFileSync(file, after);
    changed++;
    console.log('Updated', path.relative(ROOT, file));
  }
}
console.log(`Rewrote references in ${changed} files`);
