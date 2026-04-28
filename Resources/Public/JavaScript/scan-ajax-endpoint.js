import AjaxRequest from '@typo3/core/ajax/ajax-request.js';
import Notification from '@typo3/backend/notification.js';

function initSurfa11yWidget (event) {
  const button = event.target.querySelector('#surfa11y-start-scan');
  if (!button) {
    return;
  }
  const select = event.target.querySelector('#surfa11y-scan-select');
  if (!select) {
    return;
  }

  const abortController = new AbortController();

  button.addEventListener('click', () => {
    if(select.value === '0') {
      Notification.error('Error', 'Please select a site to scan.');
      return;
    }

    let request = new AjaxRequest(TYPO3.settings.ajaxUrls.surfa11y_scanEnqueue);
    const queryArguments = {
      pid: select.value,
    };
    request = request.withQueryArguments(queryArguments);

    button.disabled = true;
    request.get().then(
        (res) => {
          Notification.success('Successful', 'Successfully queued URLs.');
          button.disabled = false;
        },
        async (err) => {
          const body = await err.resolve();
          Notification.error('Error', body.message);
          button.disabled = false;
        }
      )
      .finally(() => {
        //cleanup event handlers when reloading widget
        abortController.abort();

        //refresh widgets
        const widgetSelectors = [
          '.dashboard-item[data-widget-key="surfcamp.surfa11y.queueListWidget"]',
        ];

        widgetSelectors.forEach(selector => {
          document.querySelectorAll(`${selector} button.widget-action-refresh`)
            .forEach(button => button.click());
        });
      });
  }, {
    signal: abortController.signal,
  });
}

document.addEventListener('typo3:dashboard:widget:content:rendered', initSurfa11yWidget);
