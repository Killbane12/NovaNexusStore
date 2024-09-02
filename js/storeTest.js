// document.getElementById('filter-price').addEventListener('click', function() {
//   const minPrice = document.getElementById('min-price').value;
//   const maxPrice = document.getElementById('max-price').value;
//   const queryParams = new URLSearchParams(window.location.search);
//
//   queryParams.set('min_price', minPrice);
//   queryParams.set('max_price', maxPrice);
//
//   window.location.search = queryParams.toString();
// });

function filterStoreProducts() {
  const minPrice = parseFloat(document.getElementById('min-price').value);
  const maxPrice = parseFloat(document.getElementById('max-price').value);
  // const queryParams = new URLSearchParams(window.location.search);

  let filterParameter;
  let priceParam;
  let stockParam;
  let brandParam;

  if (minPrice !== null && maxPrice !== null) {
    priceParam = "&min-price="+minPrice+"&max-price="+maxPrice;
  } else if (maxPrice === null) {
    priceParam = "&min="+minPrice;
  } else {
    priceParam = "&max="+maxPrice;
  }

  const inStock = document.getElementById('in-stock').checked;
  const onSale = document.getElementById('on-sale').checked;

  if (inStock && onSale) {
    stockParam = "stock="+inStock;
  } else if (!onSale) {
    stockParam = "&stock="+inStock;
  } else {
    stockParam = "&stock="+onSale;
  }

}


