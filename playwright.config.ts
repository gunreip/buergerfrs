import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: './tests/Browser',
    workers: 1,
    metadata: { browser: 'Chromium' },
    timeout: 180_000,
    expect: { timeout: 15_000 },
    outputDir: 'storage/app/private/playwright/results',
    reporter: [
        ['list'],
        ['html', { outputFolder: 'storage/app/private/playwright-outputs/report', open: 'never' }],
        ['./tests/Browser/support/run-history.ts'],
    ],
    use: {
        browserName: 'chromium',
        baseURL: 'https://buergerfrs.test',
        storageState: 'storage/app/private/playwright/auth.json',
        ignoreHTTPSErrors: true,
        viewport: { width: 1440, height: 1000 },
        locale: 'de-DE',
        timezoneId: 'Europe/Berlin',
        colorScheme: 'dark',
    },
});
