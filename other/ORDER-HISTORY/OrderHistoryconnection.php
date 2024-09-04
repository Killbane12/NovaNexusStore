<?php
session_start();
if (!isset($_SESSION['username'])) {
// User is not logged in, redirect to login page
  header('Location: login.html');
  exit();
}

$username = $_SESSION['username'];
$conn = new mysqli("localhost", "root", "", "novanexus");
$query = "SELECT customer_id FROM customer WHERE email='$username'";  //email as username
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
$user_id = $user['customer_id'];;

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT *
    FROM order_item oi
    INNER JOIN customer c ON oi.customer_id = c.customer_id
    INNER JOIN product p ON oi.product_id = p.product_id
    INNER JOIN orders o ON oi.order_id = o.order_id
    WHERE oi.customer_id = '$user_id'
        ";
$result = $conn->query($sql);

$rows = array();
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
  }
}

// Close the database connection
$conn->close();

// Output the order history as JSON
$json_rows = json_encode($rows);
echo $json_rows;

