<?php
global $conn;
define("ROOT", $_SERVER['DOCUMENT_ROOT'] . '/compstore');
session_start();
require_once './php/db_connection.php';
require_once './php/functions.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['customer_id']) && $_SESSION['customer_id'] !== '';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details from database
$product = null;
if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT p.*, c.category_name FROM Product p JOIN Category c ON p.category_id = c.category_id WHERE p.product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
    $stmt->close();
}

if (!$product) {
    // Redirect to 404 page or show error
    header("Location: /compstore/404.php");
    exit();
}

// Handle Add to Wishlist
if (isset($_POST['add_to_wishlist'])) {
    if (!$is_logged_in) {
        header("Location: ./php/login.php");
        exit();
    }
    $customer_id = $_SESSION['customer_id'];
    $stmt = $conn->prepare("INSERT INTO Wishlist (customer_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $customer_id, $product_id);
    $stmt->execute();
    $stmt->close();
    // You might want to add some success message here
}

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    if (!$is_logged_in) {
        header("Location: ./php/login.php");
        exit();
    }
    $customer_id = $_SESSION['customer_id'];
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Check if customer already has a cart
    $stmt = $conn->prepare("SELECT cart_id FROM Cart WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        // Create a new cart
        $stmt = $conn->prepare("INSERT INTO Cart (customer_id) VALUES (?)");
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $cart_id = $conn->insert_id;
    } else {
        $cart = $result->fetch_assoc();
        $cart_id = $cart['cart_id'];
    }
    $stmt->close();

    // Add item to cart
    $stmt = $conn->prepare("INSERT INTO Cart_Item (cart_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $cart_id, $product_id, $quantity);
    $stmt->execute();
    $stmt->close();

    // Update cart item count in session
    $_SESSION['cart_item_count'] = ($_SESSION['cart_item_count'] ?? 0) + $quantity;

    // You might want to add some success message here
}

?>

<!DOCTYPE html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <!--  <title>Product Details | NovaNexus Technologies Sri Lanka</title>-->
    <title><?php echo htmlspecialchars($product['product_name']); ?> | NovaNexus Technologies Sri Lanka</title>

    <link href="/compstore/css/style-boilerplate.css" rel="stylesheet">
    <link href="/compstore/css/style.css" rel="stylesheet">
    <link href="/compstore/css/header.css" rel="stylesheet">
    <link href="/compstore/css/footer.css" rel="stylesheet">
    <link href="/compstore/css/main_details.css" rel="stylesheet">

    <script crossorigin="anonymous" src="/compstore/js/http_kit.fontawesome.com_dc6cb5dd0e.js"></script>
    <script src="/compstore/js/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
            crossorigin="anonymous"></script>
    <script src="/compstore/js/details.js"></script>
    <script src="/compstore/js/app.js"></script>

    <meta content="" name="description">
    <meta content="" property="og:title">
    <meta content="" property="og:type">
    <meta content="" property="og:url">
    <meta content="" property="og:image">
    <meta content="" property="og:image:alt">

    <link href="./favicon.ico" rel="icon" sizes="any">
    <link href="./icon.svg" rel="icon" type="image/svg+xml">
    <link href="./icon.png" rel="apple-touch-icon">

    <link href="./site.webmanifest" rel="manifest">
    <meta content="#000000" name="theme-color">

</head>

<body>

</form>

<?php include './template/header.php'; ?>

<?php //$t = $_GET['test'];
//echo '<span>' . htmlspecialchars($t) . '</span>';
//echo "<span>$t</span>";
//?>

<div class="section-wrapper">
    <div class="section-product-details">
        <div class="section-details-left">
            <div class="product-image">
                <img id="product-image" src="<?php echo './img/products/'.htmlspecialchars($product['image']); ?>"
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>">
            </div>
        </div>
        <div class="section-details-right">
            <div class="product-breadcrumb" id="product-breadcrumb">
                <a href="/">Home</a> /
                <a href="/store">Store</a> /
                <a href="/store/pc-components">PC Components</a> /
                <a href="/store/pc-components/<?php echo strtolower($product['category_name']); ?>"><?php echo htmlspecialchars($product['category_name']); ?></a>
                                     /
                <br> <?php echo htmlspecialchars($product['product_name']); ?>
            </div>
            <div class="product-details">
                <div class="product-details-title">
                    <h1 class="product-details-title-text"
                        id="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                    <div class="product-details-brand">
                        <img id="brand-logo" src="./img/logo/<?php echo strtolower($product['brand']); ?>.png"
                             alt="<?php echo htmlspecialchars($product['brand']); ?>">
                    </div>
                </div>
                <div class="product-details-price">
                    <div class="item-amount">
                        <span class="price-unit">රු.</span>
                        <span class="product-details-price-msr-price"
                              id="price-msr-price"><?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    <div class="item-current-amount">
                        <span class="price-unit">රු.</span>
                        <span class="product-details-price-discount-price" id="price-discount-price">
                                <?php echo number_format($product['price'] * (1 - $product['discount'] / 100), 2); ?>
                            </span>
                    </div>
                </div>
                <div class="product-details-features">
                    <ul id="product-features">
                        <?php
                        $features = explode("\n", $product['other_details']);
                        foreach ($features as $feature) {
                            echo "<li>" . htmlspecialchars($feature) . "</li>";
                        }
                        ?>
                    </ul>
                </div>
                <div class="product-details-warranty">
                    <!-- You might want to add a warranty field to your Product table -->
                    <img id="warranty-image" src="./img/warranty-1year.png" alt="1 Year Warranty">
                </div>
                <div class="product-details-actions">
                    <form method="post">
                        <div class="action-quantity-and-cart">
                            <div class="quantity-control">
                                <button type="button" id="quantity-minus">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1">
                                <button type="button" id="quantity-plus">+</button>
                            </div>
                            <button type="submit" name="add_to_cart" class="add-to-cart">ADD TO CART</button>
                        </div>
                        <div>
                            <button type="submit" name="add_to_wishlist" class="add-to-wishlist">
                                <i class="fas fa-heart"></i>ADD TO WISHLIST
                            </button>
                        </div>
                    </form>
                </div>
                <br>
                <div class="product-details-meta">
                    <div id="product-sku">
                        <span class="meta-label">SKU:</span>
                        <a class="meta-content meta-sku"
                           id="meta-sku"><?php echo htmlspecialchars($product['model']); ?></a>
                    </div>
                    <div id="product-categories">
                        <span class="meta-label">Categories:</span>
                        <a class="meta-content meta-categories"
                           id="meta-categories" href="./storeTesting?search=<?php echo urlencode($product['category_name']);?>"><?php echo urlencode($product['category_name']);?></a>
                    </div>


                    <div id="product-tags">
                        <span class="meta-label">Tags:</span>
                          <?php
                          $keywords = explode(',', $product['keywords']);
                          foreach ($keywords as $keyword) {
                            echo '<a class="meta-content meta-tags" id="meta-tags" href="./storeTesting?search='.$keyword.'">'.$keyword.',</a>&nbsp;';
                          }
                          ?>
                    </div>
                </div>
                <div class="product-details-share">
                    <span class="share-label meta-label">Share:</span>
                    <?php
                    $current_url = urlencode("http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
                    $product_name = urlencode($product['product_name']);
                    ?>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $current_url; ?>"
                       id="share-facebook" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://wa.me/?text=<?php echo $product_name . ' - ' . $current_url; ?>"
                       id="share-whatsapp" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $current_url; ?>"
                       id="share-linkedin" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <a href="https://t.me/share/url?url=<?php echo $current_url; ?>&text=<?php echo $product_name; ?>"
                       id="share-telegram" target="_blank"><i class="fab fa-telegram"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include './template/footer.html'; ?>

<script>
    // Quantity control
    const quantityInput = document.getElementById("quantity");
    document.getElementById("quantity-minus").addEventListener("click", function () {
        if (quantityInput.value > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    });
    document.getElementById("quantity-plus").addEventListener("click", function () {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    });
</script>
</body>

</html>
