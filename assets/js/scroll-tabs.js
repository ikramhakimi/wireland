/**
 * Scroll tabs: marks the in-page tab (aria-current="page") whose card is in view in a scrolling panel.
 * Hooks: .js-component-scroll-tabs (wrapper with the tabs and the panel),
 *        .js-component-scroll-tabs-body (the scrolling panel; its children with an id are the sections),
 *        tab links inside the wrapper with href="#<section id>" (tabs component, links mode).
 * Behavior: the active section is the last one whose top has passed the panel top; at the very end of the panel
 *           it is the last section. A tab click or a #hash on load wins until the user scrolls again, so a short
 *           last section that cannot reach the top still keeps the tab that was clicked.
 */
(() => {
  const root = document.querySelector('.js-component-scroll-tabs');
  if (!root) return;

  const body = root.querySelector('.js-component-scroll-tabs-body');
  if (!body) return;

  const links = [...root.querySelectorAll('a.tabs-trigger[href^="#"]')];
  const items = links
    .map((link) => ({ link, section: document.getElementById(link.getAttribute('href').slice(1)) }))
    .filter((item) => item.section && body.contains(item.section));
  if (items.length === 0) return;

  const offset = 24;
  let locked   = false;
  let frame    = 0;

  const activate = (active) => {
    items.forEach((item) => {
      if (item === active) item.link.setAttribute('aria-current', 'page');
      else item.link.removeAttribute('aria-current');
    });
  };

  const update = () => {
    frame = 0;
    if (locked) return;

    const top    = body.getBoundingClientRect().top + offset;
    const at_end = body.scrollTop + body.clientHeight >= body.scrollHeight - 2;
    let active   = items[0];

    items.forEach((item) => {
      if (item.section.getBoundingClientRect().top <= top) active = item;
    });
    if (at_end && body.scrollTop > 0) active = items[items.length - 1];

    activate(active);
  };

  const lock_to = (item) => {
    locked = true;
    activate(item);
  };

  const unlock = () => {
    if (!locked) return;
    locked = false;
    cancelAnimationFrame(frame);
    update();
  };

  items.forEach((item) => item.link.addEventListener('click', () => lock_to(item)));
  body.addEventListener('scroll', () => {
    if (!frame) frame = requestAnimationFrame(update);
  }, { passive: true });
  ['wheel', 'touchmove', 'keydown'].forEach((type) => body.addEventListener(type, unlock, { passive: true }));

  const hash_item = items.find((item) => item.link.getAttribute('href') === window.location.hash);
  if (hash_item) lock_to(hash_item);
  else update();
})();
