<?php
include "conn.php"; // Include your database connection file

if (isset($_POST['submit'])) {
    // Get the submitted form data
    $user_name = $_POST['username'];
    $password = $_POST['password_hash'];

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL insert statement
    $sql_insert = "INSERT INTO admin (username, password_hash) VALUES (?, ?)";
    $stmt = $con->prepare($sql_insert);

    if ($stmt === false) {
        die("Error preparing statement: " . $con->error);
    }

    // Bind the parameters to the SQL query
    $stmt->bind_param("ss", $user_name, $hashed_password);

    // Execute the query and check for errors
    if ($stmt->execute()) {
        echo "<script>alert('Admin added successfully.'); window.location.href='admin_panel.php';</script>";
    } else {
        // Check for duplicate entry error (e.g., username already exists)
        if ($stmt->errno == 1062) {
            echo "<script>alert('Error: Username already exists.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Error adding admin: " . htmlspecialchars($stmt->error) . "'); window.history.back();</script>";
        }
    }

    // Close the statement and connection
    $stmt->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin</title>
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

        /* Style for the show/hide icon */
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #ccc;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Add Admin</h2>
    <form action="" method="post" autocomplete="off">
        <div class="form-group">
            <label for="username">User Name</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="password_hash">Password</label>
            <input type="password" name="password_hash" id="password_hash" required>
            <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility()"></i>
        </div>

        <div class="button-group">
            <button type="submit" name="submit">Add Admin</button>
            <button type="button" onclick="window.history.back();">Cancel</button>
        </div>
    </form>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password_hash');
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
