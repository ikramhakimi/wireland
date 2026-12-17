// Staff registration: role checkboxes set the default dashboard access and show the doctor profile.
// Required hooks: form.js-staff-access with data-role-presets (JSON: role key → access area keys),
// .js-staff-role checkboxes (value = role key), .js-staff-area switches (value = area key),
// #staff-doctor-profile (shown while the doctor role is ticked).
// Ticking or clearing a role resets the switches to the union of the ticked roles' presets;
// switches changed by hand afterwards stay as set until the roles change again.
document.querySelectorAll('.js-staff-access').forEach((form) => {
  const presets = JSON.parse(form.dataset.rolePresets || '{}');
  const roles   = form.querySelectorAll('.js-staff-role');
  const areas   = form.querySelectorAll('.js-staff-area');
  const doctor  = form.querySelector('#staff-doctor-profile');

  form.addEventListener('change', (event) => {
    if (!event.target.classList.contains('js-staff-role')) return;

    const ticked = Array.from(roles).filter((role) => role.checked).map((role) => role.value);
    const access = new Set(ticked.flatMap((role) => presets[role] || []));

    areas.forEach((area) => {
      area.checked = access.has(area.value);
    });
    if (doctor) {
      doctor.hidden = !ticked.includes('doctor');
    }
  });
});
