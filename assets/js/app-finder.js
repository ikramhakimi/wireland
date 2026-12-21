/**
 * App finder: live suggestions for the toolbar finder (views/components/app/finder.php).
 * Hooks: .js-component-app-finder (the search form; data-suggest-url, optional data-scope),
 *        .js-component-app-finder-panel (role="listbox"; filled with the Search page's ?format=suggest markup),
 *        .js-component-app-finder-status (polite status line for the suggestion count).
 * Behavior: from 2 characters, typing fetches suggestions (debounced; a newer search aborts the older one). The
 *           input becomes a combobox: ArrowDown/ArrowUp move the active option (aria-activedescendant), Enter opens
 *           it; with no active option Enter submits the form as usual (the scoped list or the Search page).
 *           Escape closes the panel; Tab, a click outside or leaving the finder close it too. Without JS the form
 *           submits as a plain search.
 */
(() => {
  const root = document.querySelector('.js-component-app-finder');
  if (!root) return;

  const input  = root.querySelector('input[type="search"]');
  const panel  = root.querySelector('.js-component-app-finder-panel');
  const status = root.querySelector('.js-component-app-finder-status');
  const url    = root.dataset.suggestUrl;
  if (!input || !panel || !url) return;

  const minLength = 2;
  let controller  = null;
  let timer       = 0;
  let active      = -1;
  let shownQuery  = '';

  input.setAttribute('role', 'combobox');
  input.setAttribute('aria-autocomplete', 'list');
  input.setAttribute('aria-controls', panel.id);
  input.setAttribute('aria-expanded', 'false');
  input.setAttribute('autocomplete', 'off');

  const options = () => [...panel.querySelectorAll('[role="option"]:not([aria-disabled="true"])')];

  const setActive = (index) => {
    const list = options();
    list.forEach((option, optionIndex) => {
      option.setAttribute('aria-selected', optionIndex === index ? 'true' : 'false');
    });
    active = list[index] ? index : -1;
    if (active < 0) {
      input.removeAttribute('aria-activedescendant');
      return;
    }
    input.setAttribute('aria-activedescendant', list[active].id);
    list[active].scrollIntoView({ block: 'nearest' });
  };

  const open = () => {
    if (panel.innerHTML.trim() === '') return;
    panel.hidden = false;
    input.setAttribute('aria-expanded', 'true');
  };

  const close = () => {
    panel.hidden = true;
    input.setAttribute('aria-expanded', 'false');
    setActive(-1);
  };

  const clear = () => {
    if (controller) controller.abort();
    panel.innerHTML    = '';
    shownQuery         = '';
    status.textContent = '';
    close();
  };

  const render = (html, query) => {
    panel.innerHTML = html;
    shownQuery      = query;
    setActive(-1);
    if (html.trim() === '') {
      clear();
      return;
    }
    const count = panel.querySelectorAll('[data-finder-result]').length;
    status.textContent = count === 0 ? 'No matches' : `${count} ${count === 1 ? 'suggestion' : 'suggestions'}`;
    open();
  };

  const load = (query) => {
    if (controller) controller.abort();
    controller = new AbortController();

    const params = new URLSearchParams({ format: 'suggest', q: query });
    if (root.dataset.scope) params.set('scope', root.dataset.scope);

    fetch(`${url}?${params}`, { signal: controller.signal, headers: { Accept: 'text/html' } })
      .then((response) => (response.ok ? response.text() : ''))
      .then((html) => {
        if (input.value.trim() === query) render(html, query);
      })
      .catch((error) => {
        if (error.name !== 'AbortError') clear();
      });
  };

  input.addEventListener('input', () => {
    clearTimeout(timer);
    const query = input.value.trim();
    if (query.length < minLength) {
      clear();
      return;
    }
    timer = setTimeout(() => load(query), 150);
  });

  input.addEventListener('focus', () => {
    if (shownQuery !== '' && shownQuery === input.value.trim()) open();
  });

  input.addEventListener('keydown', (event) => {
    const list = options();

    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      if (list.length === 0) return;
      event.preventDefault();
      if (panel.hidden) open();
      const step = event.key === 'ArrowDown' ? 1 : -1;
      const next = active < 0 ? (step > 0 ? 0 : list.length - 1) : (active + step + list.length) % list.length;
      setActive(next);
      return;
    }

    if (event.key === 'Enter' && !panel.hidden && list[active]) {
      event.preventDefault();
      window.location.assign(list[active].href);
      return;
    }

    if (event.key === 'Escape' && !panel.hidden) {
      event.preventDefault();
      close();
      return;
    }

    if (event.key === 'Tab') close();
  });

  // Pointer hover marks the option, so the keyboard continues from where the pointer is.
  panel.addEventListener('pointermove', (event) => {
    const option = event.target.closest('[role="option"]');
    const index  = options().indexOf(option);
    if (index >= 0 && index !== active) setActive(index);
  });

  // Keep focus in the input while choosing with the pointer; the link still opens on click.
  panel.addEventListener('mousedown', (event) => event.preventDefault());

  root.addEventListener('focusout', (event) => {
    if (!root.contains(event.relatedTarget)) close();
  });

  document.addEventListener('pointerdown', (event) => {
    if (!root.contains(event.target)) close();
  });

  // Coming back through the browser cache: the panel may hold an old list.
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) clear();
  });
})();
