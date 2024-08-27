<?php
require 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if the stock record ID is provided in the URL
if (isset($_GET['id'])) {
    $stock_record_id = intval($_GET['id']);

    // Fetch the current stock details from the database
    $sql = "SELECT product_id, quantity FROM Stock WHERE stock_record_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $stock_record_id);
    $stmt->execute();
    $stmt->bind_result($product_id, $quantity);
    $stmt->fetch();
    $stmt->close();
} else {
    echo "<script>alert('No stock record ID provided.'); window.location.href = 'admin_panel.php';</script>";
    exit();
}

// Handle form submission
if (isset($_POST["submit"])) {
    $new_product_id = $_POST["product_id"];
    $new_quantity = $_POST["quantity"];
    $last_updated = date('Y-m-d H:i:s'); // Current timestamp

    try {
        // Update data in the Stock table
        $sql = "UPDATE Stock SET product_id = ?, quantity = ?, last_updated = ? WHERE stock_record_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("iisi", $new_product_id, $new_quantity, $last_updated, $stock_record_id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Stock record updated successfully');
                    window.location.href ='admin_panel.php';
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        echo "<script>
                alert('Error: " . $e->getMessage() . "');
                window.history.back();
              </script>";
    }

    $stmt->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Update</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
        /* Your existing styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #000;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .form-container {
            max-width: 700px;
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

        .form-group select,
        .form-group input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
            color: #fff;
            background-color: #333;
        }

        .form-group button[type="submit"],
        .form-group button[type="button"] {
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

        .form-group button[type="submit"]:hover,
        .form-group button[type="button"]:hover {
            background-color: #000;
        }

        .button-group {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Update Stock Record</h2>
    <form action="" method="post" autocomplete="off">
        <div class="form-group">
            <label for="product_id">Product Name:</label>
            <select name="product_id" id="product_id" required>
                <option value="" disabled>Select a product</option>
                <?php
                // Fetch product IDs and names from the Product table
                $result = $con->query("SELECT product_id, product_name FROM Product");
                while ($row = $result->fetch_assoc()) {
                    $selected = ($row['product_id'] == $product_id) ? "selected" : "";
                    echo "<option value='{$row['product_id']}' $selected>{$row['product_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" id="quantity" value="<?= htmlspecialchars($quantity) ?>" required>
        </div>
        <!-- Hidden input for last_updated -->
        <input type="hidden" name="last_updated" value="<?= date('Y-m-d H:i:s') ?>">
        <div class="button-group">
            <button type="submit" name="submit">Update Stock</button>
            <button type="button" onclick="window.history.back();">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>
