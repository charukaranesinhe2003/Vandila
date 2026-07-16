const fs = require('fs');
const path = require('path');

function walk(dir, out = []) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) walk(full, out);
    else if (entry.name.endsWith('.php')) out.push(full);
  }
  return out;
}

let n = 0;
for (const file of walk(path.join(__dirname, '..', 'views'))) {
  let t = fs.readFileSync(file, 'utf8');
  const before = t;

  t = t.replace(
    /href="assets\/css\/dashboard\.css\?v=<\?php echo time\(\); \?>"/g,
    'href="<?php echo htmlspecialchars(function_exists(\'vt_asset_url\') ? vt_asset_url(\'assets/css/dashboard.css\') : \'assets/css/dashboard.css\'); ?>"'
  );
  t = t.replace(
    /src="assets\/js\/dashboard-responsive\.js\?v=<\?php echo time\(\); \?>"/g,
    'src="<?php echo htmlspecialchars(function_exists(\'vt_asset_url\') ? vt_asset_url(\'assets/js/dashboard-responsive.js\') : \'assets/js/dashboard-responsive.js\'); ?>" defer'
  );
  t = t.replace(
    /assets\/js\/experiences\.js\?v=<\?= time\(\) \?>/g,
    "assets/js/experiences.js?v=<?= @filemtime(__DIR__.'/../assets/js/experiences.js') ?: 1 ?>"
  );
  t = t.replace(
    /\$hero_image='assets\/images\/experiencebanner\.webp\?v=' \. time\(\);/,
    "$hero_image='assets/images/experiencebanner.webp';"
  );
  t = t.replace(/assets\/images\/placeholder\.jpg/g, 'assets/images/home.webp');
  t = t.replace(/assets\/images\/maldives\.jpg/g, 'assets/images/maldives.webp');

  if (t !== before) {
    fs.writeFileSync(file, t);
    n++;
    console.log('fixed', path.relative(path.join(__dirname, '..'), file));
  }
}
console.log('files', n);
