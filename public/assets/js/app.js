document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('[data-menu-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (toggle && nav) toggle.addEventListener('click', () => nav.classList.toggle('is-open'));

  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!confirm(form.dataset.confirm || 'Lanjutkan tindakan ini?')) event.preventDefault();
    });
  });

  const service = document.getElementById('service-select');
  const weight = document.getElementById('weight-input');
  const pickup = document.getElementById('pickup-check');
  const address = document.getElementById('address-wrap');
  const estimate = document.getElementById('estimate-value');
  const rupiah = value => 'Rp' + Math.round(value).toLocaleString('id-ID');
  function calculate() {
    if (!estimate) return;
    const price = Number(service?.selectedOptions[0]?.dataset.price || 0);
    const kg = Number(weight?.value || 0);
    const extra = pickup?.checked ? 5000 : 0;
    estimate.textContent = rupiah(price * kg + extra);
    if (address) address.hidden = !pickup?.checked;
    const textarea = address?.querySelector('textarea');
    if (textarea) textarea.required = !!pickup?.checked;
  }
  [service, weight, pickup].forEach(el => el?.addEventListener('input', calculate));
  calculate();
});
