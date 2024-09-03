<?php
require 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Fetch admin data for the update form
$admin_id = intval($_GET['id']); // Ensure admin_id is an integer

$sql = "SELECT username, password_hash FROM admin WHERE admin_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($username, $password_hash);
$stmt->fetch();
$stmt->close();

// Handle form submission for updating the admin
if (isset($_POST["submit"])) {
    $user_name = $_POST["username"];
    $new_password = $_POST["password"];

    // Only update the password if a new one is provided
    if (!empty($new_password)) {
        $password = password_hash($new_password, PASSWORD_BCRYPT);
    } else {
        $password = $password_hash; // Retain the old password if not updating
    }

    try {
        // Update data in the admin table
        $sql_update = "UPDATE admin SET username = ?, password_hash = ? WHERE admin_id = ?";
        $stmt_update = $con->prepare($sql_update);
        $stmt_update->bind_param("ssi", $user_name, $password, $admin_id);

        if ($stmt_update->execute()) {
            echo "<script>
                    alert('Admin updated successfully');
                    window.location.href ='admin_panel.php';
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) { // Duplicate entry error code
            echo "<script>
                    alert('Username already exists');
                    window.history.back();
                  </script>";
        } else {
            echo "<script>
                    alert('Error: " . $e->getMessage() . "');
                    window.history.back();
                  </script>";
        }
    }

    $stmt_update->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Admin</title>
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
            position: relative; /* Positioning for the icon */
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #fff;
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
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

        .button-group {
            text-align: center;
        }

        /* Style for the show/hide icon */
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #ccc;
            margin-bottom: 5px; /* Add this line */
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Update Admin</h2>
    <form action="" method="post" autocomplete="off">
        <div class="form-group">
            <label for="username">User Name</label>
            <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div class="form-group">
            <label for="password">New Password (leave blank to keep current password)</label>
            <input type="password" name="password" id="password">
            <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility()"></i>
        </div>

        <div class="button-group">
            <button type="submit" name="submit" class="btn">Update Admin</button>
            <button type="button" onclick="window.history.back();" class="btn">Cancel</button>
        </div>
    </form>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.querySelector('.toggle-password');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>
