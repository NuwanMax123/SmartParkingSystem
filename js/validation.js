document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('bookingForm');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    let valid = true;
    const requiredFields = form.querySelectorAll('[required]');

    requiredFields.forEach(function (field) {
      field.classList.remove('is-invalid');
      if (!field.value.trim()) {
        valid = false;
        field.classList.add('is-invalid');
      }
    });

    const slotSelected = form.querySelector('input[name="slot_choice"]:checked');
    if (!slotSelected) valid = false;

    const phone = form.querySelector('input[name="phone"]');
    if (phone && phone.value && !/^[0-9+\-\s]{7,15}$/.test(phone.value)) {
      valid = false;
      phone.classList.add('is-invalid');
    }

    if (!valid) {
      e.preventDefault();
    }
  });
});