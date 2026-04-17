document.addEventListener('DOMContentLoaded', function () {
  const btn = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.site-nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      const open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
});

  const chips = document.querySelectorAll('.filter-chip');
  const cards = document.querySelectorAll('.service-card');
  if (chips.length && cards.length) {
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        const filter = chip.getAttribute('data-filter');
        chips.forEach(function (c) { c.classList.remove('is-active'); });
        chip.classList.add('is-active');
        cards.forEach(function (card) {
          const category = card.getAttribute('data-category');
          const match = filter === 'all' || category === filter;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }
