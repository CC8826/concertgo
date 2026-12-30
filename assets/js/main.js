// assets/js/main.js — ConcertGo

// Auto-dismiss alerts after 4 seconds
document.querySelectorAll('.alert-cg-success, .alert-cg-error').forEach(el => {
  setTimeout(() => { el.style.opacity='0'; el.style.transition='opacity .4s'; setTimeout(()=>el.remove(),400); }, 4000);
});

// Confirm dangerous actions
document.querySelectorAll('[data-confirm]').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.confirm)) e.preventDefault();
  });
});

// Live ticket price calculator
const qtyInput = document.getElementById('quantity');
const priceEl  = document.getElementById('unit-price');
const totalEl  = document.getElementById('total-price');
if (qtyInput && priceEl && totalEl) {
  const unitPrice = parseFloat(priceEl.dataset.price);
  qtyInput.addEventListener('input', () => {
    const qty = Math.max(1, parseInt(qtyInput.value) || 1);
    totalEl.textContent = 'MYR ' + (unitPrice * qty).toFixed(2);
  });
}
