<?php
session_start();
global $conn;
require_once 'db_connection.php';
//require_once './functions.php';

$product_id = '';
$customer_id = $_SESSION['customer_id'];
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;

// Check if user is logged in
$is_logged_in = isset($_SESSION['customer_id']) && $_SESSION['customer_id'] !== '';
if (!$is_logged_in) {
//  sleep(5);
  header("Location: ../login.html");
  exit();
}

echo '<script>console.log("ccust id is'.$customer_id.'")</script>';

if (isset($_GET['add_to_cart'])) {
  $product_id = intval($_GET['add_to_cart']);
  addItemToCart($conn, $product_id,$quantity);
}
if (isset($_GET['add_to_wishlist'])) {
  $product_id = intval($_GET['add_to_wishlist']);
  addItemToWishlist($conn, $product_id);
}
?>

<?php

function addItemToWishlist($conn, $product_id) {
  if (isset($_GET['add_to_wishlist'])) {
    $customer_id = $_SESSION['customer_id'];
    $stmt = $conn->prepare("INSERT INTO Wishlist (customer_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $customer_id, $product_id);
    $stmt->execute();
    $stmt->close();

    echo '<script>alert("Added to wishlist successfully!")</script>';
    header('Location: ../wishlist.php');
  }
  else {
    echo '<script>alert("Wishlist Failed!")</script>';
    header('Location: ../details.php?id='.$product_id);
  }
}
?>

<?php
function addItemToCart($conn, $product_id, $quantity)
{
  global $conn;
  if (isset($_GET['add_to_cart'])) {
    $customer_id = $_SESSION['customer_id'];

    // Check if customer already has a cart
    $stmt = $conn->prepare("SELECT cart_id FROM Cart WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {

      // if not, create new cart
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

    echo '<script>alert("Added to cart successfully!")</script>';
    header('Location: ../cart.php');
  }
}

