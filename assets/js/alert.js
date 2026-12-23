// Dismissible alerts, including alerts inserted after page load.
// Required hooks: .js-component-alert-dismiss inside an .alert.
// Hides the alert for this page view only and moves focus to the next focusable element, or to <main>.
const ALERT_FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), '
  + 'textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

function next_focus_target(alert) {
  const focusable = [...document.querySelectorAll(ALERT_FOCUSABLE)]
    .filter((element) => !alert.contains(element) && element.getClientRects().length > 0);
  const next = focusable.find((element) => alert.compareDocumentPosition(element) & Node.DOCUMENT_POSITION_FOLLOWING);
  return next || document.querySelector('main');
}

document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) return;
  const dismiss = event.target.closest('.js-component-alert-dismiss');
  if (!dismiss) return;

  const alert = dismiss.closest('.alert');
  if (!alert) return;

  const target = next_focus_target(alert);
  alert.hidden = true;
  if (!target) return;
  if (!target.hasAttribute('tabindex') && target.matches('main')) target.setAttribute('tabindex', '-1');
  target.focus();
});
