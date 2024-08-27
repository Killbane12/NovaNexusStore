<?php
require 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Handle form submission
if (isset($_POST["submit"])) {
    $product_id = $_POST["product_id"];
    $quantity = $_POST["quantity"];
    $last_updated = date('Y-m-d H:i:s'); // Current timestamp

    try {
        // Insert data into the Stock table
        $sql = "INSERT INTO Stock (product_id, quantity, last_updated) VALUES (?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("iis", $product_id, $quantity, $last_updated);

        if ($stmt->execute()) {
            echo "<script>
                    alert('New stock inserted successfully');
                    window.location.href ='admin_panel.php';
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) { // Duplicate entry error code
            echo "<script>
                    alert('Primary Key Duplicate');
                    window.history.back();
                  </script>";
        } else {
            echo "<script>
                    alert('Error: " . $e->getMessage() . "');
                    window.history.back();
                  </script>";
        }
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
    <title>Stock Upload</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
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
    <h2>Stock Insert Form</h2>
    <form action="" method="post" autocomplete="off">
        <div class="form-group">
            <label for="product_id">Product Name:</label>
            <select name="product_id" id="product_id" required>
                <option value="" disabled selected>Select a product</option>
                <?php
                // Fetch product IDs and names from the Product table
                $result = $con->query("SELECT product_id, product_name FROM Product");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['product_id']}'>{$row['product_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" id="quantity" required>
        </div>
        <!-- Hidden input for last_updated -->
        <input type="hidden" name="last_updated" value="<?= date('Y-m-d H:i:s') ?>">
        <div class="button-group">
            <button type="submit" name="submit">Add Stock</button>
            <button type="button" onclick="window.history.back();">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>
