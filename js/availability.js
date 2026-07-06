document.addEventListener('DOMContentLoaded', function () {
  const filterBtns = document.querySelectorAll('.sps-filter-btn');
  const slots = document.querySelectorAll('.sps-avail-slot');
  const emptyMsg = document.getElementById('availEmpty');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');
      let visibleCount = 0;

      slots.forEach(function (slot) {
        const matches = filter === 'all' || slot.getAttribute('data-status') === filter;
        slot.style.display = matches ? '' : 'none';
        if (matches) visibleCount++;
      });

      if (emptyMsg) emptyMsg.classList.toggle('d-none', visibleCount > 0);
    });
  });

  // "Last updated" ticker — purely cosmetic, simulates live refresh
  const lastUpdatedEl = document.getElementById('lastUpdated');
  let seconds = 0;
  if (lastUpdatedEl) {
    setInterval(function () {
      seconds += 5;
      lastUpdatedEl.textContent = seconds + 's ago';
    }, 5000);
  }
});