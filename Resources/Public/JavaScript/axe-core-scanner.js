const { AxeBuilder } = require('@axe-core/playwright');
const playwright = require('playwright');

/** Accepts Arguments urls="https://url.com,http://test.de" - need to be wrapped into double quotes and further URLs separated by comma */
/*
 * Example Result - Array with objects containing the following properties:
    {
        error: null, // If an error occurs, this will contain the error object
        passes: [
            {
                id: 'aria-allowed-attr',
                impact: null,
                tags: [
                    'cat.aria',
                    'wcag2a',
                    'wcag412',
                    'EN-301-549',
                    'EN-9.4.1.2',
                    'RGAAv4',
                    'RGAA-7.1.1'
                ],
                description: "Ensure an element's role supports its ARIA attributes",
                help: 'Elements must only use supported ARIA attributes',
                helpUrl: 'https://dequeuniversity.com/rules/axe/4.11/aria-allowed-attr?application=playwright',
                nodes: [
                    {
                      any: [],
                      all: [Array],
                      none: [Array],
                      impact: null,
                      html: '<input type="text" value="" class="city-input ac_input ui-autocomplete-input" autocomplete="off" id="from0" name="from0" tabindex="1" role="textbox" aria-autocomplete="list" aria-haspopup="true">',
                      target: [Array]
                    }, ...
                ]
            }, ...
        ],
        incomplete: [
            { SAME AS PASSES }, ...
        ],
        violations: [
            { SAME AS PASSES }, ...
        ],
        url: 'https://typo3.org'
    }
*/

(async () => {
    const TEST_URLS = extractURLsFromProcessArgv(process.argv);
    if(!TEST_URLS || !TEST_URLS.length) return;

    try {
        const browser = await playwright.chromium.launch({ headless: true });
        const context = await browser.newContext({ ignoreHTTPSErrors: true });
        const results_per_page = await Promise.all(
          TEST_URLS.map(async url => {
              const { passes, incomplete, violations } = await runAxeScan(url, context);
              return { passes, incomplete, violations, url };
          })
        );
        await browser.close();
        process.stdout.write(JSON.stringify(results_per_page));
        return results_per_page;
    } catch(e) {
        process.stderr.write(JSON.stringify(createError(e)));
    }

})();

function extractURLsFromProcessArgv(argv) {
    /*
    * First Argument is always the node binary directory
    * Second Argument is always the absolute path from which node is called
    * Arguments after that should be the URLs
    * Argument urls= need to be wrapped into double quotes and URLs separated by comma
    * Example: node axe-core-scanner.js urls="https://dequeuniversity.com/demo/mars/,https://www.google.com/"
    */

    const urlsStrMatch = 'urls=';
    let urls = [];
    for(let index = 0; index < argv.length; index++) {
        const parameter = argv[index];
        if(index === 0 || index === 1 || !parameter) continue;

        // You can potentially add further parameter checks here
        if(parameter.includes(urlsStrMatch)) {
            const urlsString = parameter.replace(urlsStrMatch, '');
            urls = urlsString.split(',');
            if(typeof urls === 'string') urls = [urls];
        }
    }
    return urls;
}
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