// Preview on tablet/desktop; preserve real patient links on mobile and modified clicks.
// Required hook: .js-component-patients-preview with aria-controls pointing to its drawer.
// Register before drawer.js so the shared handler can open the promoted trigger.
(() => {
  const previewViewport = window.matchMedia('(min-width: 48rem)');

  document.addEventListener('click', (event) => {
    const link = event.target.closest('.js-component-patients-preview');
    if (!link) return;
    link.classList.toggle('js-component-drawer-open', previewViewport.matches);
  });

  previewViewport.addEventListener('change', (event) => {
    if (event.matches) return;
    document.querySelectorAll('.js-component-patients-preview').forEach((link) => {
      link.classList.remove('js-component-drawer-open');
      const drawer = document.getElementById(link.getAttribute('aria-controls'));
      if (drawer?.open) drawer.close();
    });
  });
})();
