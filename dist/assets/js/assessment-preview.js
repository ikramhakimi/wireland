/**
 * Assessment preview (Patient Sees)
 * Purpose: On the dashboard review page, shows under the Care Plan or Consultation Outcome form what the patient's
 *   account will show once it is saved: the message, the prescription items (days per order), the recommended
 *   products and, with a consultation, its booking button. Updates on every input; hidden without JS.
 * Required DOM hooks: .js-assessment-preview inside the plan <form> (hidden), with .js-assessment-preview-message
 *   (data-empty: placeholder text), .js-assessment-preview-items (<ul>) and .js-assessment-preview-cta.
 *   Reads the form's fields by name: rx_items[], rx_supply[<id>], products[], consult_mode, message, and the
 *   section switches #assessment-plan-rx, #assessment-plan-products, #assessment-plan-consultation.
 *   Also in the same form: .js-assessment-plan-summary (footer line naming the plan parts; hidden without JS).
 *   Product filter: .js-assessment-product-finder holds the filter <input>, the .js-assessment-product rows
 *   (data-name: lowercase product name) and .js-assessment-product-empty (shown when nothing matches).
 *   Rows hide only while filtered out; ticked products stay ticked.
 */
(() => {
  // Visible text of a forms/choice label, without its Required marker.
  const choiceText = (input) => {
    const text = input.labels?.[0]?.querySelector('.choice-text');
    return text ? text.firstChild.textContent.trim() : input.value;
  };

  const isOn = (form, id) => {
    const toggle = form.querySelector(`#${id}`);
    // No switch (e.g. Prescription left out of the outcome form) means the part is off.
    return Boolean(toggle && toggle.checked);
  };

  const item = (name, detail) => {
    const row = document.createElement('li');
    row.className = 'assessment-preview-item flex items-baseline justify-between gap-3 py-2';
    const label = document.createElement('span');
    label.className = 'color-strong';
    label.textContent = name;
    row.append(label);
    if (detail) {
      const meta = document.createElement('span');
      meta.className = 'shrink-0 text-xs color-muted';
      meta.textContent = detail;
      row.append(meta);
    }
    return row;
  };

  // Chosen consultation type (select label), or '' while Consultation is off or nothing is chosen.
  const consultMode = (form) => {
    const select = form.elements.consult_mode;
    if (!isOn(form, 'assessment-plan-consultation') || !select?.value) return '';
    return select.selectedOptions[0]?.textContent.trim() || '';
  };

  const plural = (count, word) => `${count} ${word}${count === 1 ? '' : 's'}`;

  // Footer line: what the plan holds so far.
  const renderSummary = (form, summary) => {
    if (!summary) return;
    const parts = [];
    const rx    = isOn(form, 'assessment-plan-rx')
      ? form.querySelectorAll('input[name="rx_items[]"]:checked').length : 0;
    const basic = isOn(form, 'assessment-plan-products')
      ? form.querySelectorAll('input[name="products[]"]:checked').length : 0;
    const mode  = consultMode(form);
    if (rx) parts.push(plural(rx, 'prescription item'));
    if (basic) parts.push(plural(basic, 'product'));
    if (mode) parts.push(mode);
    summary.textContent = parts.length ? parts.join(' · ') : 'Nothing added to the plan yet.';
    summary.classList.toggle('color-muted', parts.length === 0);
    summary.hidden = false;
  };

  document.querySelectorAll('.js-assessment-preview').forEach((preview) => {
    const form    = preview.closest('form');
    const message = preview.querySelector('.js-assessment-preview-message');
    const items   = preview.querySelector('.js-assessment-preview-items');
    const cta     = preview.querySelector('.js-assessment-preview-cta');
    if (!form || !message || !items || !cta) return;
    const summary = form.querySelector('.js-assessment-plan-summary');

    const render = () => {
      renderSummary(form, summary);

      const text = (form.elements.message?.value || '').trim();
      message.textContent = text || message.dataset.empty || '';
      message.classList.toggle('color-muted', text === '');
      message.classList.toggle('italic', text === '');

      const rows = [];
      if (isOn(form, 'assessment-plan-rx')) {
        form.querySelectorAll('input[name="rx_items[]"]:checked').forEach((input) => {
          const supply = form.querySelector(`[name="rx_supply[${input.value}]"]`)?.value || '';
          rows.push(item(choiceText(input), supply ? `${supply} days per order` : ''));
        });
      }
      if (isOn(form, 'assessment-plan-products')) {
        form.querySelectorAll('input[name="products[]"]:checked').forEach((input) => {
          rows.push(item(choiceText(input), ''));
        });
      }
      items.replaceChildren(...rows);
      items.hidden = rows.length === 0;

      const mode = consultMode(form);
      cta.textContent = mode ? `Book a ${mode}` : '';
      cta.hidden = !mode;
    };

    form.addEventListener('input', render);
    form.addEventListener('change', render);
    preview.hidden = false;
    render();
  });

  // Product filter: show the rows whose name holds the typed text.
  document.querySelectorAll('.js-assessment-product-finder').forEach((finder) => {
    const input = finder.querySelector('input:not([type="checkbox"])');
    const rows  = finder.querySelectorAll('.js-assessment-product');
    const empty = finder.querySelector('.js-assessment-product-empty');
    if (!input || !rows.length) return;

    const filter = () => {
      const query = input.value.trim().toLowerCase();
      let shown   = 0;
      rows.forEach((row) => {
        const match = row.dataset.name.includes(query);
        row.hidden  = !match;
        shown += match ? 1 : 0;
      });
      if (empty) empty.hidden = shown > 0;
    };

    input.addEventListener('input', filter);
    // Enter in the filter must not submit the plan.
    input.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') event.preventDefault();
    });
  });
})();
