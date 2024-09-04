<?php
require 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Fetch carousel details for the dropdown list
$carousel = [];
$sql = "SELECT carousel_id, image FROM carousel";
if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $carousel[] = $row;
    }
    $result->close();
}

// Check if carousel ID is provided
$carousel_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$product_details = null;

if ($carousel_id) {
    $sql = "SELECT * FROM carousel WHERE carousel_id = ?";
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param("i", $carousel_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $product_details = $result->fetch_assoc();
        } else {
            echo "<script>alert('No carousel found with ID $carousel_id'); window.location.href = 'admin_panel.php';</script>";
            exit;
        }
        $stmt->close();
    }
}

// Handle form submission
if (isset($_POST["submit"])) {
    $carousel_id = $_POST["carousel_id"];
    $image = $product_details['image']; // Default to current image if no new file is uploaded

    if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $fileName = $_FILES["image"]["name"];
        $fileSize = $_FILES["image"]["size"];
        $tmpName = $_FILES["image"]["tmp_name"];

        $validImageExtensions = ['jpg', 'jpeg', 'png'];
        $imageExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($imageExtension, $validImageExtensions)) {
            echo "<script>alert('Invalid Image Extension'); window.history.back();</script>";
        } else if ($fileSize > 10000000) { // 10MB size limit
            echo "<script>alert('Image Size Is Too Large'); window.history.back();</script>";
        } else {
            $newImageName = uniqid() . '.' . $imageExtension;
            $targetPath = 'images2/' . $newImageName;
            if (move_uploaded_file($tmpName, $targetPath)) {
                $image = $newImageName; // Update image name if new file is uploaded
            } else {
                echo "<script>alert('Error moving uploaded file'); window.history.back();</script>";
                exit;
            }
        }
    }

    $query = "UPDATE carousel SET image=? WHERE carousel_id=?";
    if ($stmt = $con->prepare($query)) {
        $stmt->bind_param("si", $image, $carousel_id);
        if ($stmt->execute()) {
            echo "<script>
                alert('Successfully Updated');
                window.location.href = 'admin_panel.php';
            </script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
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
    <title>Update Carousel Image</title>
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
        .form-group input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
            color: #fff;
            background-color: #333;
        }
        .form-group img {
            max-width: 150px;
            height: auto;
            margin-top: 10px;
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
        <h2>Update Carousel Image</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="carousel_id" value="<?php echo htmlspecialchars($product_details['carousel_id'] ?? ''); ?>">
            <div class="form-group">
                <label for="image">New Image</label>
                <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png">
                <?php if (!empty($product_details['image'])): ?>
                    <p>Current Image:</p>
                    <img src="images2/<?php echo htmlspecialchars($product_details['image']); ?>" alt="Current Image">
                <?php endif; ?>
            </div>
            <div class="form-group">
                <button type="submit" name="submit" class="btn">Update Image</button>
                <button type="button" onclick="window.history.back();" class="btn">Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>
