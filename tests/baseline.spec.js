const { test, expect } = require('@playwright/test');

const publicRoutes = [
  '',
  'about.php',
  'contact.php',
  'tours.php',
  'destinations.php',
  'experiences.php',
  'gallery.php'
];

test.describe('Baseline Verification & Responsive Overflow Check', () => {
  publicRoutes.forEach(route => {
    test(`Baseline for ${route}`, async ({ page }) => {
      // Collect console errors
      const consoleErrors = [];
      page.on('console', msg => {
        if (msg.type() === 'error') {
          consoleErrors.push(msg.text());
        }
      });

      // Collect network failures
      const networkFailures = [];
      page.on('response', response => {
        if (response.status() >= 400 && response.status() !== 401 && response.status() !== 403) {
          networkFailures.push(`${response.status()} - ${response.url()}`);
        }
      });

      await page.goto(route, { waitUntil: 'networkidle' });

      // Check for horizontal overflow
      const hasOverflow = await page.evaluate(() => {
        const acceptableTolerance = 5; // allow up to 5px tolerance
        return document.documentElement.scrollWidth > window.innerWidth + acceptableTolerance;
      });
      
      expect(hasOverflow, 'Page should not have horizontal overflow').toBeFalsy();

      // Log errors if any
      if (consoleErrors.length > 0) {
        console.error(`Console errors on ${route}:`, consoleErrors);
      }
      if (networkFailures.length > 0) {
        console.error(`Network failures on ${route}:`, networkFailures);
      }

      // Visual regression screenshot
      await expect(page).toHaveScreenshot({ fullPage: true });
    });
  });
});
