<!-- FETCH CATEGORIES FUNCTION ------------------------>

<?php
function fetchCategories($conn)
{
  $categories = array();
  $sql = "SELECT category_id, category_name FROM Category ORDER BY category_name";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $categories[] = $row;
    }
  }

  return $categories;
}

?>


<!-- FETCH FEATURED PRODUCTS FUNCTION ------------------------>

<?php
function fetchFeaturedProducts($conn)
{
  $featuredProducts = array();
  $sql = "SELECT p.product_id, p.product_name, p.brand, p.model, p.price, p.image, p.discount, c.category_name
            FROM Product p
            INNER JOIN featured_items f ON p.product_id = f.product_id
            INNER JOIN Category c ON p.category_id = c.category_id
            ORDER BY f.Featured_id";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $featuredProducts[] = $row;
    }
  }

  return $featuredProducts;
}

?>

<!-- GENERATE PRODUCTS FUNCTION ------------------------>

<?php
function generateProductItemHTML($product): string
{
  $productId = $product['product_id'];
  $productName = $product['product_name'];
  $category = $product['category_name'];
  $actualPrice = $product['price'];
  $discountPercentage = $product['discount'];
  $discountPrice = $actualPrice * (1 - $discountPercentage / 100);
  $imageFilename = $product['image'];

  $itemAmountSegment = '';
  $itemDiscountbadge = '';

  if ($discountPercentage > 0) {
    $itemAmountSegment = "<div class='item-amount'><span class='price-unit'>රු.</span><span class='featured-item-text-msr-price'>" . number_format($actualPrice, 2) . "</span></div>";
    $itemDiscountbadge = "<div class='discount-badge'><span class='discount-badge-value'>-{$discountPercentage}%</span></div>";
  }

  $html = "
    <div class='featured-list-item'>
        <div class='featured-item-imageBox'>
            <div class='featured-item-imageBox-img'>
                <img src='./img/products/{$imageFilename}' alt='{$productName}'>
            </div>
            {$itemDiscountbadge}
            <div class='hover-options option-1'>
                <button class='add-to-cart' data-product-id='{$productId}'>
                    <div class='add-to-cart-text'>
                        <span>ADD TO CART</span>
                        <span class='fa-solid fa-cart-shopping cart-icon'></span>
                    </div>
                </button>
            </div>
            <div class='hover-options quick-options'>
                <span class='wishlist-icon' data-product-id='{$productId}'><i class='fas fa-heart'></i></span>
                <span class='quickview-icon' data-product-id='{$productId}'><i class='fas fa-search'></i></span>
            </div>
        </div>
        <div class='featured-item-text'>
            <span class='featured-item-text-name'>{$productName}</span>
            <div class='featured-item-text-price'>
                {$itemAmountSegment}
                <div class='item-current-amount'>
                    <span class='price-unit'>රු.</span>
                    <span class='featured-item-text-discount-price'>" . number_format($discountPrice, 2) . "</span>
                </div>
            </div>
        </div>
    </div>";

  return $html;
}

?>


