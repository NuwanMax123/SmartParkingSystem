function updateDashClock() {
  const now = new Date();
  const dateEl = document.getElementById('dashDate');
  const timeEl = document.getElementById('dashTime');
  if (!dateEl || !timeEl) return;

  const dateOptions = { year: 'numeric', month: 'long', day: 'numeric' };
  dateEl.textContent = now.toLocaleDateString('en-US', dateOptions);
  timeEl.textContent = now.toLocaleTimeString('en-US');
}

updateDashClock();
setInterval(updateDashClock, 1000);

// ===== Live slot status polling =====
function refreshSlotStatus() {
  fetch('api/get-slot-status.php')
    .then(res => res.json())
    .then(data => {
      data.slots.forEach(slot => {
        const el = document.querySelector(`[data-slot="${slot.slot_number}"]`);
        if (el) {
          el.className = 'sps-slot ' + slot.status.toLowerCase();
        }
      });
    })
    .catch(err => console.error('Slot status fetch failed:', err));
}

setInterval(refreshSlotStatus, 5000); // 5 seconds  check