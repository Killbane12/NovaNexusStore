<!-- FETCH CATEGORIES FUNCTION ------------------------>
<?php
function fetchCategories($conn): array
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
function fetchFeaturedProducts($conn): array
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


<!-- FETCH AND CREATE PRODUCT ITEMS FUNCTION ------------------------>
<?php
function generateProducts($conn, $searchTerm = '')
{
  $whereClause = '';
  $params = [];
  $paramTypes = '';

  if ($searchTerm) {
    $searchTerm = "%$searchTerm%";
    $whereClause = "WHERE p.product_name LIKE ? OR p.brand LIKE ? OR p.model LIKE ? OR p.keywords LIKE ? OR c.category_name LIKE ?";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $paramTypes = 'sssss';
  }

  $sql = "SELECT * FROM Product p
            INNER JOIN Category c
              ON p.category_id = c.category_id
              $whereClause
            ORDER BY
            CASE WHEN stock_status = 'On Sale' THEN 1
                 WHEN stock_status = 'In Stock' THEN 2
                 ELSE 3 END,
            date_added DESC";

  $stmt = $conn->prepare($sql);

  if (!empty($params)) {
    $stmt->bind_param($paramTypes, ...$params);
  }

  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
// CALLING generateProductItemHTML TO GENERATE THE HTML FOR EACH PRODUCT ITEM
      echo generateProductItemHTML($product);
    }
  } else {
    echo "<div class='no-results'>No products found matching your search criteria.</div>";
  }

  $stmt->close();
}

?>


<!-- GENERATE PRODUCTS HTML CODE FUNCTION ------------------------>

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
                <img src='/compstore/img/products/$imageFilename' alt='$productName'>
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


<!-- GENERATE SIDEBAR FUNCTION ------------------------>

<?php
function generateSidebar($conn)
{
  // Price Range section
  echo "
    <form method='get' action=''>
      <div class='sidebar-section'>
          <h4>FILTER BY PRICE</h4>
          <div class='sidebar-filter-fields price-range'>
              <div class='price-range-field'>
                  <div class='price-range-field-single'>
                    <label for='min-price' class='filter-item-label'>රු. </label>
                    <input type='number' id='min-price' placeholder='Min Price' value='1500'>
                  </div>
                  <div class='price-range-field-single'>
                    <label for='max-price' class='filter-item-label'>රු. </label>
                    <input type='number' id='max-price' placeholder='Max Price' value='450000'>
                  </div>
              </div>
              <button id='filter-price'>Filter</button>
          </div>
      </div>";

  // Stock Status section
  echo "
    <div class='sidebar-section'>
        <h4>STOCK STATUS</h4>
        <div class='sidebar-filter-fields stock-checkboxes'>
          <div class='checkbox_item'>
            <input type='checkbox' id='in-stock' name='stock_status[]' value='In Stock'>
            <label for='in-stock' class='filter-item-label'>In Stock</label>
          </div>
          <div class='checkbox_item'>
            <input type='checkbox' id='out-of-stock' name='stock_status[]' value='Out of Stock'>
            <label for='out-of-stock' class='filter-item-label'>Out of Stock</label>
          </div>
          <div class='checkbox_item'>
            <input type='checkbox' id='on-sale' name='stock_status[]' value='On Sale'>
            <label for='on-sale' class='filter-item-label'>On Sale</label>
          </div>
        </div>
    </div>";

  // Brands (Fetching dynamicaly from the datbase)
  echo "<div class='sidebar-section'>
            <h4>BRANDS</h4>
            <div class='sidebar-filter-fields brand-checkboxes'>";

  $sql = "SELECT DISTINCT brand FROM Product ORDER BY brand";
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    echo "<div class='checkbox_item'>
            <input type='checkbox' id='{$row['brand']}' name='brand[]' value='{$row['brand']}'>
            <label for='{$row['brand']}' class='filter-item-label'>{$row['brand']}</label>
          </div>";
  }
  echo "</form></div></div>";

  $stmt->close();
}

?>


<!-- GENERATE SITE MAP FUNCTION ------------------------>

<?php
function generateSitemap($conn)
{
  // Dynamic breadcrumb based on the search or category
  if (isset($_GET['search'])) {
    $search = htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8');
    echo "<a href='/compstore'>Home</a> > <a href='/compstore/storetesting'>Store</a> > <span>Search Results for \"$search\"</span>";
  } else {
    echo "<a href='/compstore'>Home</a> > <span>All Products</span>";
  }
}

?>



