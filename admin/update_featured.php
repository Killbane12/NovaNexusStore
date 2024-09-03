<?php
require 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if Featured ID is provided
$Featured_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($Featured_id) {
    $sql = "SELECT * FROM featured_items WHERE Featured_id = ?";
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param("i", $Featured_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $category_details = $result->fetch_assoc();
        } else {
            echo "<script>alert('No featured item found with ID $Featured_id'); window.location.href = 'admin_panel.php';</script>";
            exit;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Error preparing statement: " . $con->error . "'); window.location.href = 'admin_panel.php';</script>";
        exit;
    }
}

// Handle form submission
if (isset($_POST["submit"])) {
    $Featured_id = $_POST["Featured_id"];
    $product_id = $_POST["product_id"];

    // Update data in the featured_items table
    $sql = "UPDATE featured_items SET product_id=? WHERE Featured_id=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ii", $product_id, $Featured_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Featured item updated successfully');
                window.location.href = 'admin_panel.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . $stmt->error . "');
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
    <title>Update Featured Item</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-Pj2oGkBOUGLHgX0kPbkh+rcQe01ylp3RReSnKLWcl1u5NyVr8lXkL94ECv1k3lj8IvIldJN9K1OhwhmU2C5bPA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* General styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #000;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #ffffff;
        }

        .form-container {
            max-width: 700px;
            width: 100%;
            background-color: #191919;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            color: #ffffff;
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

        .form-group input[type="text"],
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

        .form-group button[type="submit"] {
            background-color: #090909;
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .form-group button[type="submit"]:hover {
            background-color: #000;
        }

        .form-group .cancel-btn {
            background-color: #090909;
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            margin-left: 10px;
        }

        .form-group .cancel-btn:hover {
            background-color: #000;
        }

        .btn {
            background-color: #090909;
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
        .box {
            background-color: #191919;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Update Featured Item</h2>
    <form action="" method="post" autocomplete="off">
        <div class="form-group">
            <label for="Featured_id">Featured ID:</label>
            <input class="box" type="number" name="Featured_id" id="Featured_id" value="<?php echo htmlspecialchars($category_details['Featured_id'] ?? ''); ?>" required readonly>
        </div>
        <div class="form-group">
            <label for="product_id">Product:</label>
            <select class="box" name="product_id" id="product_id" required>
                <option value="">Select Product</option>
                <?php
                // Fetch products for the dropdown
                $sql_products = "SELECT product_id, product_name FROM product";
                $result_products = $con->query($sql_products);

                if ($result_products->num_rows > 0) {
                    while ($row = $result_products->fetch_assoc()) {
                        $selected = ($row['product_id'] == $category_details['product_id']) ? 'selected' : '';
                        echo "<option value='" . $row['product_id'] . "' $selected>" . $row['product_name'] . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <button class="btn" type="submit" name="submit">Update Featured Item</button>
            <button class="btn cancel-btn" type="button" onclick="window.location.href='admin_panel.php'">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>
