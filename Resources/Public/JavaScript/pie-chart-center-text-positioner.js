import RegularEvent from '@typo3/core/event/regular-event.js';
import { DashboardWidgetContentRenderedEvent } from '@typo3/dashboard/dashboard.js';
import { Chart } from '@typo3/dashboard/contrib/chartjs.js';

new RegularEvent(
  DashboardWidgetContentRenderedEvent.eventName,
  (_event, widgetElement) => {
    const canvas = widgetElement.querySelector('canvas');
    const centerLabel = widgetElement.querySelector('[data-surfa11y-center-text]');

    if (!canvas || !centerLabel) {
      return;
    }

    requestAnimationFrame(() => {
      const chart = Chart.getChart(canvas);
      const arc = chart?.getDatasetMeta(0)?.data?.[0];

      if (!arc) {
        return;
      }

      centerLabel.style.left = `${arc.x}px`;
      centerLabel.style.top = `${arc.y}px`;
    });
  }
).delegateTo(document, '.dashboard-item');
