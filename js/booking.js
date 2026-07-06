document.addEventListener('DOMContentLoaded', function () {
  const slotPicks = document.querySelectorAll('.sps-slot-pick.available');

  slotPicks.forEach(function (pick) {
    pick.addEventListener('click', function () {
      slotPicks.forEach(function (p) { p.classList.remove('selected'); });
      pick.classList.add('selected');
    });
  });
});