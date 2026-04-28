const { AxeBuilder } = require('@axe-core/playwright');
const playwright = require('playwright');
const http = require('http');

const PORT = 3000;

const server = http.createServer((req, res) => {
    if (req.method !== 'POST' || req.url !== '/scan') {
        res.writeHead(404, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: 'Not found. POST to /scan with {"urls": [...]}' }));
        return;
    }

    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', async () => {
        let urls;
        try {
            ({ urls } = JSON.parse(body));
        } catch {
            res.writeHead(400, { 'Content-Type': 'application/json' });
            res.end(JSON.stringify({ error: 'Invalid JSON body' }));
            return;
        }

        if (!Array.isArray(urls) || urls.length === 0) {
            res.writeHead(400, { 'Content-Type': 'application/json' });
            res.end(JSON.stringify({ error: 'urls must be a non-empty array' }));
            return;
        }

        try {
            const browser = await playwright.chromium.launch({ headless: true });
            const context = await browser.newContext({ ignoreHTTPSErrors: true});

            const results = await Promise.all(
                urls.map(async url => {
                    const { passes, incomplete, violations } = await runAxeScan(url, context);
                    return { passes, incomplete, violations, url };
                })
            );

            await browser.close();

            res.writeHead(200, { 'Content-Type': 'application/json' });
            res.end(JSON.stringify(results));
        } catch (e) {
            res.writeHead(500, { 'Content-Type': 'application/json' });
            res.end(JSON.stringify(createError(e)));
        }
    });
});

server.listen(PORT, () => {
    console.log(`surfa11y scanner listening on port ${PORT}`);
});

async function runAxeScan(url, playwrightContext) {
    const page = await playwrightContext.newPage();
    await page.goto(url);
    try {
        return await new AxeBuilder({ page }).analyze();
    } catch (e) {
        return createError(e);
    }
}

function createError(e) {
    return {
        error: {
            message: e?.message ?? String(e),
            stack: e?.stack ?? null,
        }
    };
}
