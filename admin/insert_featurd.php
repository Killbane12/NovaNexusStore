<?php
include "conn.php"; 

// Fetch products for the dropdown
$sql_products = "SELECT product_id, product_name FROM product";
$result_products = $con->query($sql_products);

if (isset($_POST['submit'])) {
    $featured_id = $_POST['Featurd_id'];
    $product_id = $_POST['product_id'];
    $last_updated = date('Y-m-d H:i:s'); 

    $sql_insert = "INSERT INTO featured_items (featured_id, product_id, last_updated) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql_insert);

    if ($stmt === false) {
        die("Error preparing statement: " . $con->error);
    }

    $stmt->bind_param("iis", $featured_id, $product_id, $last_updated); // Adjusted to 'iis' for integer and string

    try {
        if ($stmt->execute()) {
            echo "<script>alert('Featured item added successfully.'); window.location.href='admin_panel.php';</script>";
        }
    } catch (mysqli_sql_exception $e) {
        // Check for duplicate entry error (e.g., if a unique constraint exists)
        if ($e->getCode() == 1062) {
            echo "<script>alert('Error: Featured ID already exists. Please choose a different ID.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Error adding Featured item: " . htmlspecialchars($e->getMessage()) . "'); window.history.back();</script>";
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
    <title>Insert Featured Item</title>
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
            position: relative;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #fff;
        }

        .form-group input[type="text"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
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

        .button-group {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Insert Featured Item</h2>
    <form action="" method="post" autocomplete="off">
        <div class="form-group">
            <label for="Featurd_id">Featured ID</label>
            <input type="text" name="Featurd_id" id="Featurd_id" required>
        </div>
        <div class="form-group">
            <label for="product_id">Product</label>
            <select name="product_id" id="product_id" required>
                <option value="">Select Product</option>
                <?php
                // Populate dropdown options from the fetched product data
                if ($result_products->num_rows > 0) {
                    while ($row = $result_products->fetch_assoc()) {
                        echo "<option value='" . $row['product_id'] . "'>" . $row['product_name'] . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <!-- Hidden last_updated input field -->
        <input type="hidden" name="last_updated" value="<?php echo date('Y-m-d H:i:s'); ?>">

        <div class="button-group">
            <button type="submit" name="submit" class="btn">Add Featured Item</button>
            <button type="button" onclick="window.history.back();" class="btn">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>
