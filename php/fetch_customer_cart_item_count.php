<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "novanexus";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get username and password from the form
$userID = $_SESSION['user_id'];

$sql = "SELECT COUNT(cart_item.cart_item_id)
        FROM
            cart_item
            JOIN cart ON cart_item.cart_id = cart.cart_id
        WHERE
            cart.customer_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$count = mysqli_fetch_assoc($result)['COUNT(cart_item.cart_item_id)'];

$_SESSION['cart_item_count'] = $count;

//echo $count;

//if ($result->num_rows == 1) {
//  $row = $result->fetch_assoc();
//  session_start();
//  $_SESSION['user_id'] = $row['customer_id'];
//  echo $row['email'];
//  if ($_SESSION['user_id'] == null || $_SESSION['user_id'] == "") {
//    header("Location: ../login.html");
//  } else {
//    header("Location: ../");
//  }
//
//
////  if ($_SESSION['role'] === 'admin') {
////    header("Location: ../ictUnitReport.php");
////  } elseif ($_SESSION['role'] === 'director') {
////    if ($_SESSION['division'] === "Environment Education Training and Special Project" || $_SESSION['division'] === "Additional Secretary Office" || $_SESSION['division'] === "Media" || $_SESSION['division'] === "Secretary Staff" || $_SESSION['division'] === "Minister Office"){
////      $_SESSION['name'] = $row['name'];
////      $_SESSION['user_id'] = $row['user_id'];
////      $_SESSION['give_access'] = true;
////      header("Location: ../dirReportICT.php");
////    } else {
////      header("Location: ../dirReportDivisional.php");
////    }
////  } else {
////    echo "Invalid role!";
////  }
//} else {
//  echo "Invalid username or password!";
//}

$stmt->close();
$conn->close();
?>

