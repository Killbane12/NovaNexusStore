document.getElementById('filter-price').addEventListener('click', function() {
  const minPrice = document.getElementById('min-price').value;
  const maxPrice = document.getElementById('max-price').value;
  const queryParams = new URLSearchParams(window.location.search);

  queryParams.set('min_price', minPrice);
  queryParams.set('max_price', maxPrice);

  window.location.search = queryParams.toString();
});
