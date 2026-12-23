import fs from 'fs';
const c = fs.readFileSync('smk-mutuharjo-learning/resources/views/pages/profile.blade.php', 'utf8');

const wholeHtml = c.substring(0, c.lastIndexOf('<script>'));
const openDivMatches = wholeHtml.match(/<div[ >]/g) || [];
const closeDivMatches = wholeHtml.match(/<\/div>/g) || [];
console.log('Matches count: open =', openDivMatches.length, 'close =', closeDivMatches.length);

let openCount = 0;
let closeCount = 0;
const regex = /<\/?div[^>]*>/g;
let m;
while ((m = regex.exec(wholeHtml)) !== null) {
    if (m[0].startsWith('</')) closeCount++;
    else openCount++;
}
console.log('Regex while count: open =', openCount, 'close =', closeCount);
