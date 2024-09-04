<?php
include "conn.php";

// Get user input
$product_name = $_GET['product_name'] ?? '';
$expected_price = $_GET['expected_price'] ?? '';

// Build the query
$query = "SELECT * FROM product WHERE 1=1";

if (!empty($product_name)) {
    $query .= " AND product_name LIKE '%" . $con->real_escape_string($product_name) . "%'";
}

if (!empty($expected_price)) {
    $query .= " AND price <= " . (int)$expected_price;
}

$result = $con->query($query);

if ($result === false) {
    echo "Error in query: " . $con->error;
} else {
    if ($result->num_rows > 0) {
        echo '<div class="content" id="category-info">';
        while ($row = $result->fetch_assoc()) {
            echo '
                <div class="product-box">
                    <div class="icon_box">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <i class="fa-solid fa-heart"></i>
                        <i class="fa-solid fa-magnifying-glass search-icon" data-product=\'' . json_encode($row) . '\'></i>
                    </div>
                    <img src="images2/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['product_name']) . '">
                    <h3>' . htmlspecialchars($row['product_name']) . '</h3>
                    <p>Model: ' . htmlspecialchars($row['model']) . '</p>
                    <p>RS ' . htmlspecialchars($row['price']) . '/=</p>
                </div>
            ';
        }
        echo '</div>';
    } else {
        echo "<p>No products found.</p>";
    }
}

$con->close();
?>
