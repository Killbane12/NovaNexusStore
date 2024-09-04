<?php
require 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Fetch categories for the dropdown list
$categories = [];
$sql = "SELECT category_id, category_name FROM category";
if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    $result->close();
}

// Check if product ID is provided
$product_id = isset($_GET['id']) ? $_GET['id'] : null;
$product_details = null;

if ($product_id) {
    $sql = "SELECT * FROM product WHERE product_id = ?";
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $product_details = $result->fetch_assoc();
        }
        $stmt->close();
    }
}

// Handle form submission
if (isset($_POST["submit"])) {
    $product_id = $_POST["product_id"];
    $product_name = $_POST["product_name"];
    $model = $_POST["model"];
    $brand = $_POST["brand"];
    $price = $_POST["price"];
    $origin = $_POST["origin"];
    $image = $product_details['image']; // Default to current image
    $category_id = $_POST["category_id"];
    $other_details = $_POST["other_details"];
    $stock_status = $_POST["stock_status"];
    $date_added = $_POST["date_added"];
    $discount = $_POST["discount"];

    // Check for duplicate product ID
    $checkDuplicateSql = "SELECT COUNT(*) FROM product WHERE product_id = ?";
    if ($stmt = $con->prepare($checkDuplicateSql)) {
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        if ($count > 1) {
            echo "<script>alert('Error: The product ID is duplicated.');</script>";
            $stmt->close();
            $con->close();
            exit;
        }
        $stmt->close();
    }

    if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $fileName = $_FILES["image"]["name"];
        $fileSize = $_FILES["image"]["size"];
        $tmpName = $_FILES["image"]["tmp_name"];

        $validImageExtensions = ['jpg', 'jpeg', 'png'];
        $imageExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($imageExtension, $validImageExtensions)) {
            echo "<script>alert('Invalid Image Extension');</script>";
        } else if ($fileSize > 10000000) { // 10MB size limit
            echo "<script>alert('Image Size Is Too Large');</script>";
        } else {
            $newImageName = uniqid() . '.' . $imageExtension;
            move_uploaded_file($tmpName, 'images2/' . $newImageName);
            $image = $newImageName; // Update image name if new file is uploaded
        }
    }

    $query = "UPDATE product SET product_name=?, model=?, brand=?, price=?, origin=?, image=?, category_id=?, other_details=?, stock_status=?, date_added=?, discount=? WHERE product_id=?";
    if ($stmt = $con->prepare($query)) {
        $stmt->bind_param("sssdssisssdi", $product_name, $model, $brand, $price, $origin, $image, $category_id, $other_details, $stock_status, $date_added, $discount, $product_id);
        if ($stmt->execute()) {
            echo "<script>
                alert('Successfully Updated');
                window.location.href = 'admin_panel.php';
            </script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }

    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" />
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
            max-width: 900px;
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
        .form-columns {
            display: flex;
            gap: 20px;
        }
        .form-column {
            flex: 1;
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
        .form-group input[type="file"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
            color: #fff;
            background-color: #333;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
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
        .current-image {
            max-width: 150px;
            height: auto;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Update Product Form</h2>
        <form action="" method="post" autocomplete="off" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_details['product_id']); ?>">
            <div class="form-columns">
                <div class="form-column">
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" name="product_name" id="product_name" value="<?php echo htmlspecialchars($product_details['product_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="model">Model</label>
                        <input type="text" name="model" id="model" value="<?php echo htmlspecialchars($product_details['model']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="brand">Brand</label>
                        <input type="text" name="brand" id="brand" value="<?php echo htmlspecialchars($product_details['brand']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" name="price" id="price" step="0.01" value="<?php echo htmlspecialchars($product_details['price']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="origin">Origin</label>
                        <input type="text" name="origin" id="origin" value="<?php echo htmlspecialchars($product_details['origin']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" required>
                            <option value="" disabled>Select Category</option>
                            <?php foreach ($categories as $category) { ?>
                                <option value="<?php echo $category['category_id']; ?>" <?php echo ($category['category_id'] == $product_details['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['category_name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-column">
                    <div class="form-group">
                        <label for="stock_status">Stock Status</label>
                        <select name="stock_status" id="stock_status" required>
                            <option value="In Stock" <?php echo ($product_details['stock_status'] == 'In Stock') ? 'selected' : ''; ?>>In Stock</option>
                            <option value="Out of Stock" <?php echo ($product_details['stock_status'] == 'Out of Stock') ? 'selected' : ''; ?>>Out of Stock</option>
                            <option value="On Sale" <?php echo ($product_details['stock_status'] == 'On Sale') ? 'selected' : ''; ?>>On Sale</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date_added">Date Added</label>
                        <input type="text" name="date_added" id="date_added" value="<?php echo htmlspecialchars($product_details['date_added']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="discount">Discount</label>
                        <input type="number" name="discount" id="discount" step="0.01" value="<?php echo htmlspecialchars($product_details['discount']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png">
                        <?php if ($product_details['image']) { ?>
                            <p>Current Image:</p>
                            <img src="images2/<?php echo htmlspecialchars($product_details['image']); ?>" alt="Current Image" class="current-image">
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label for="other_details">Other Details</label>
                        <textarea name="other_details" id="other_details"><?php echo htmlspecialchars($product_details['other_details']); ?></textarea>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" name="submit" class="btn">Update Product</button>
                <button type="button" onclick="window.history.back();" class="btn">Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>
