const { chromium } = require('playwright');
(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: 1280, height: 800 } });
  await page.goto('http://localhost/vandila/experiences.php', { waitUntil: 'networkidle' });
  const overflowingElements = await page.evaluate(() => {
    return Array.from(document.querySelectorAll('input')).filter(
      el => el.getBoundingClientRect().right > window.innerWidth || el.scrollWidth > window.innerWidth
    ).map(el => el.outerHTML);
  });
  console.log(overflowingElements);
  await browser.close();
})();
