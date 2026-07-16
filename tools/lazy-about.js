const fs = require('fs');
const file = require('path').join(__dirname, '..', 'views', 'about.php');
let t = fs.readFileSync(file, 'utf8');
t = t.replace(/<img (?![^>]*\bloading=)([^>]*src="assets\/images\/about\/[^"]+\.webp"[^>]*)>/g, '<img loading="lazy" decoding="async" $1>');
fs.writeFileSync(file, t);
console.log('about lazy-load attributes added');
