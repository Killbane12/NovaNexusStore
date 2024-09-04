<?php
require 'conn.php';

// Fetch orders for the order dropdown list
$result_orders = $con->query("SELECT order_id FROM `orders`");

// Fetch products for the product dropdown list
$result_products = $con->query("SELECT DISTINCT product_id, product_name FROM product");

// Handle AJAX request to fetch products for a specific order
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Fetch products associated with the selected order
    $query_products = $con->prepare("SELECT DISTINCT p.product_id, DISTINCT p.product_name 
                                     FROM product p
                                     INNER JOIN order_Item oi ON p.product_id = oi.product_id 
                                     WHERE oi.order_id = ?");
    $query_products->bind_param("i", $order_id);
    $query_products->execute();
    $result_products = $query_products->get_result();

    // Output product options as HTML
    $options = "";
    while ($row = $result_products->fetch_assoc()) {
        $options .= "<option value='" . $row['product_id'] . "'>" . htmlspecialchars($row['product_name']) . "</option>";
    }
    echo $options;
    exit;
}

// Handle form submission
if (isset($_POST['submit'])) {
    $order_id = $_POST['order_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    // Validate input
    if (empty($order_id) || empty($product_id) || empty($quantity) || empty($price)) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    if (!is_numeric($quantity) || !is_numeric($price)) {
        echo "<script>alert('Quantity and price must be numeric values.'); window.history.back();</script>";
        exit;
    }

    // Prepare and execute the insert query
    $stmt = $con->prepare("INSERT INTO order_item (order_item_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);

    try {
        $stmt->execute();
        echo "<script>
            alert('Order item successfully inserted.');
            window.location.href = 'admin_panel.php';
        </script>";
    } catch (mysqli_sql_exception $e) {
        echo "<script>
            alert('Database Error: " . $e->getMessage() . "');
            window.history.back();
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Order Item</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-Pj2oGkBOUGLHgX0kPbkh+rcQe01ylp3RReSnKLWcl1u5NyVr8lXkL94ECv1k3lj8IvIldJN9K1OhwhmU2C5bPA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #fff;
            margin: 0;
        }
        .form-container {
            max-width: 600px;
            width: 100%;
            background-color: #191919;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            color: #fff;
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #fff;
        }
        .form-group input[type="number"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
            color: #fff;
            background-color: #333;
        }
        .btn {
            background-color: #393939;
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            margin-right: 10px;
        }

        .btn:hover {
            background-color: #000;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Insert Order Item</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="order_id">Order ID</label>
                <select name="order_id" id="order_id" required>
                    <option value="">Select Order</option>
                    <?php while ($row = $result_orders->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row['order_id']); ?>"><?php echo htmlspecialchars($row['order_id']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="product_id">Product Name</label>
                <select name="product_id" id="product_id" required>
                    <option value="">Select Product</option>
                    <?php while ($row = $result_products->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row['product_id']); ?>"><?php echo htmlspecialchars($row['product_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" required>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" name="price" id="price" step="0.01" required>
            </div>
            <button type="submit" name="submit" class="btn">Insert Order Item</button>
            <button type="button" class="btn" onclick="window.location.href='admin_panel.php'">Cancel</button>
        </form>
    </div>

    <script>
        document.getElementById('order_id').addEventListener('change', function() {
            var order_id = this.value;
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'your_php_file.php?order_id=' + order_id, true); // Update this with the correct PHP file URL
            xhr.onload = function() {
                if (xhr.status === 200) {
                    var productDropdown = document.getElementById('product_id');
                    productDropdown.innerHTML = "<option value=''>Select Product</option>" + xhr.responseText;
                }
            };
            xhr.send();
        });
    </script>
</body>
</html>
