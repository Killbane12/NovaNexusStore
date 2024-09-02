<?php
session_start();

// Establish a single database connection
$conn = new mysqli("localhost", "root", "", "novanexus");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if the user_id key is set in the session
if (!isset($_SESSION['user_id'])) {
  die("User ID not set in session");
}

// Retrieve the customer ID from the session
$user_id = $_SESSION['user_id'];


// Retrieve the order history using a single query
$sql = "SELECT *
        FROM order_item oi
        INNER JOIN customer c ON oi.customer_id = c.customer_id
        INNER JOIN product p ON oi.product_id = p.product_id
        INNER JOIN orders o ON oi.order_id = o.order_id
        WHERE oi.customer_id = ?
        ORDER BY o.order_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Retrieve the order history rows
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

