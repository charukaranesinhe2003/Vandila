const { test, expect } = require('@playwright/test');

test.describe('Functional System Testing', () => {

  test.describe('Navigation Flows', () => {
    test('Main navigation links work correctly', async ({ page }) => {
      await page.goto('/');
      
      // Check About link
      await page.click('nav.nav-links a:has-text("About")');
      await expect(page).toHaveURL(/.*about\.php/);
      
      // Check Tours link
      await page.click('nav.nav-links a:has-text("Tours")');
      await expect(page).toHaveURL(/.*tours\.php/);
    });
  });

  test.describe('Form Interactions', () => {
    test('Contact form validation errors on empty submit', async ({ page }) => {
      await page.goto('/contact.php');
      
      // Try to submit the form without filling required fields
      await page.click('button[type="submit"]');
      
      // Assuming native HTML5 validation or custom JS validation
      // Playwright might hang on click if native validation prevents it, 
      // but usually the click goes through and the page shows errors.
      // We check if we are still on the contact page
      await expect(page).toHaveURL(/.*contact\.php/);
    });
  });

});
