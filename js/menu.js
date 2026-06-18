document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('searchInput');
  const filterButtons = document.querySelectorAll('[data-category-filter]');
  const cards = document.querySelectorAll('[data-product-card]');

  function filterProducts() {
    const term = (searchInput?.value || '').toLowerCase();
    const selectedCategory = document.querySelector('[data-category-filter].active')?.dataset.categoryFilter || 'all';

    cards.forEach(function (card) {
      const category = card.dataset.category || '';
      const name = card.dataset.name || '';
      const matchesSearch = name.includes(term);
      const matchesCategory = selectedCategory === 'all' || category === selectedCategory;
      card.style.display = matchesSearch && matchesCategory ? '' : 'none';
    });
  }

  searchInput?.addEventListener('input', filterProducts);

  filterButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      filterButtons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      filterProducts();
    });
  });
});
