// Sync the select-all checkbox with the current table page and submit filter changes.
// Hooks: .js-component-ui-overview-table contains optional select-all/select-row hooks;
// .js-component-ui-overview-filters is a GET form, in the table or in the layout subtoolbar.
document.querySelectorAll('.js-component-ui-overview-table').forEach((table) => {
  const selectAll = table.querySelector('.js-component-ui-overview-select-all');
  const rows = Array.from(table.querySelectorAll('.js-component-ui-overview-select-row'));

  const updateSelection = () => {
    const selected = rows.filter((row) => row.checked).length;
    selectAll.checked = rows.length > 0 && selected === rows.length;
    selectAll.indeterminate = selected > 0 && selected < rows.length;
  };

  // Tables without row selection still need the filter auto-submit below.
  if (selectAll) {
    selectAll.addEventListener('change', () => {
      rows.forEach((row) => {
        row.checked = selectAll.checked;
      });
      updateSelection();
    });

    rows.forEach((row) => row.addEventListener('change', updateSelection));
    updateSelection();
  }
});

document.querySelectorAll('.js-component-ui-overview-filters').forEach((filters) => {
  filters.querySelectorAll('select').forEach((select) => {
    select.addEventListener('change', () => filters.requestSubmit());
  });
});
