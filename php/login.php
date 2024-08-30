<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "novanexus";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

//global variables
$stmtCartCount = "";
$stmtUser = "";
$customerPhone = "";
$customerAddress = "";


// Get username and password from the form
$email = $_POST['email'];
$password = $_POST['password'];

$sqlUser = "SELECT * FROM customer WHERE email = ? AND password_hash = ?";

$sqlCartICount = "SELECT COUNT(cart_item.cart_item_id) AS row_count,
                              cart.cart_id
                  FROM cart_item
                  JOIN cart ON cart_item.cart_id = cart.cart_id
                  WHERE cart.customer_id = ?";

$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("ss", $email, $password);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();

if ($resultUser->num_rows == 1) {
  $rowUser = $resultUser->fetch_assoc();

  $customerID = $rowUser["customer_id"];
  $customerEmail = $rowUser["email"];
  $customerName = $rowUser["first_name"] . " " . $rowUser["last_name"];

  if (isset($rowUser["phone"]) || $rowUser["phone"] !== "") {
    $customerPhone = $rowUser["phone"];
  }
  if (isset($rowUser["address"]) || $rowUser["address"] !== "") {
    $customerAddress = $rowUser["address"];
  }

  $stmtCartCount = $conn->prepare($sqlCartICount);
  $stmtCartCount->bind_param("s", $customerID);
  $stmtCartCount->execute();
  $resultCartCount = $stmtCartCount->get_result();
  $cartCount = mysqli_fetch_assoc($resultCartCount)['row_count'];

  if ($customerID == null || $customerID == "") {
    header("Location: ../login.html");
  } else {
    session_start();
    $_SESSION['customer_id'] = $customerID;
    $_SESSION['customer_email'] = $customerEmail;
    $_SESSION['customer_name'] = $customerName;
    $_SESSION['customer_phone'] = $customerPhone;
    $_SESSION['customer_address'] = $customerAddress;

    $_SESSION['cart_item_count'] = $cartCount;
    sleep(0.075);
    header("Location: ../");
  }
} else {
  echo "Invalid username or password!";
}

$stmtUser->close();
$stmtCartCount->close();
$conn->close();
?>
</body>
</html>
