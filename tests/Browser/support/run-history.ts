import { execFileSync } from 'node:child_process';
import type { FullResult, Reporter } from '@playwright/test/reporter';

// Registered after the HTML reporter, which finishes writing the ZIP and its attachments first.
export default class RunHistory implements Reporter {
    onEnd(result: FullResult) {
        try {
            execFileSync('php', ['tests/Browser/support/archive-run.php', String(result.startTime.getTime())], { stdio: 'inherit' });
        } catch (error) {
            console.error('Could not archive the Playwright report.', error);
            return { status: 'failed' as const };
        }
    }
}
