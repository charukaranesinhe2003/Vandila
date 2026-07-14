const { defineConfig, devices } = require('@playwright/test');

module.exports = defineConfig({
  testDir: './tests',
  timeout: 30000,
  expect: { timeout: 5000 },
  fullyParallel: false,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 2 : 0,
  workers: 1,
  reporter: 'html',
  use: {
    baseURL: 'http://localhost/vandila/',
    trace: 'on-first-retry',
    ignoreHTTPSErrors: true,
  },
  projects: [
    { name: 'Mobile', use: { ...devices['iPhone 12'], browserName: 'chromium' } },
    { name: 'Tablet', use: { ...devices['iPad (gen 7)'], browserName: 'chromium' } },
    { name: 'Desktop', use: { ...devices['Desktop Chrome'], browserName: 'chromium' } },
  ],
});
