<?php
session_start();
require 'conn.php'; // Ensure this file contains the database connection code

// Initialize variables
$error = '';
$is_admin_authenticated = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the SQL statement to prevent SQL injection
    $stmt = $con->prepare("SELECT admin_id, password FROM log_in WHERE user_name = ?");
    $stmt->bind_param("s", $user_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $stored_password = $row['password'];

        // Verify the password
        if (password_verify($password, $stored_password)) {
            // Password is correct, set session variable and flag
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['user_name'] = $user_name;
            $is_admin_authenticated = true;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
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
    <title>Admin Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #191919;
            padding: 0;
            margin: 0;
            color: #fff;
            display: flex;
            height: 100vh;
        }

        .navbar {
            width: 17%;
            background-color: #333;
            padding: 10px;
            height: 100%;
            box-sizing: border-box;
            overflow-y: auto;
        }

        .navbar a {
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            display: block;
            text-align: center;
            background-color: #333;
        }

        .navbar a.active {
            background-color: #090909;
            color: white;
        }

        .navbar a:hover {
            background-color: #000;
        }

        .content {
            width: 83%;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .login-container {
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
            display: <?php echo $is_admin_authenticated ? 'none' : 'block'; ?>;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #3d619b;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #b3b3b3;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            border: none;
            background-color: #2c2c2c;
            color: #fff;
            font-size: 16px;
        }

        .form-group .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #b3b3b3;
            font-size: 20px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #3d619b;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-btn:hover {
            background-color: #2b4771;
        }

        .admin-section {
            display: <?php echo $is_admin_authenticated ? 'block' : 'none'; ?>;
            width: 100%;
            max-width: 1000px;
            margin: auto;
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
        }

        .scrollable-table {
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .admin-table th, .admin-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #444;
        }

        .admin-table th {
            background-color: #333;
            color: #fff;
        }

        .admin-table td {
            background-color: #2c2c2c;
        }

        .action-btn {
            padding: 8px 12px;
            background-color: #3d619b;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .action-btn:hover {
            background-color: #2b4771;
        }

        .delete-btn {
            background-color: #d9534f;
        }

        .delete-btn:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="#" onclick="showSection('categories', this)">Categories</a>
        <a href="#" onclick="showSection('products', this)">Products</a>
        <a href="#" onclick="showSection('stock', this)">Stock</a>
        <a href="#" onclick="showSection('customer', this)">Customer</a>
        <a href="#" onclick="showSection('orders', this)">Orders</a>
        <a href="#" onclick="showSection('wishlist', this)">Wish List</a>
        <a href="admin_login.php" class="<?php echo $is_admin_authenticated ? 'active' : ''; ?>">Admin</a>
    </div>

    

    <div class="content">
        <!-- Login Form -->
        <div class="login-container">
            <h1 id="test">Login</h1>
            <form action="" method="post">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Enter Username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter Password" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fa-solid fa-eye" id="toggle-icon"></i>
                    </span>
                </div>
                <?php if ($error) { ?>
                    <p style="color: red; text-align: center;"><?php echo $error; ?></p>
                <?php } ?>
                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>

        <!-- Admin Section -->
        <div id="admin" class="admin-section">
            <h2>Admin Management</h2>
            <h4>Add a new admin <button class="btn" onclick="window.location.href='insert_admin.php'">Add New</button></h4>
            <div class="scrollable-table">
                <table class="admin-table">
                    <tr>
                        <th>Admin ID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    include "conn.php";
                    $sql_admin = "SELECT admin_id, user_name, password FROM log_in";
                    $result_admin = $con->query($sql_admin);
                    if ($result_admin) {
                        if ($result_admin->num_rows > 0) {
                            while ($row = $result_admin->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($row["admin_id"]) . "</td>
                                        <td>" . htmlspecialchars($row["user_name"]) . "</td>
                                        <td>****</td> <!-- Display fixed number of asterisks instead of the password -->
                                        <td>
                                            <a href='update_admin.php?id=" . htmlspecialchars($row["admin_id"]) . "' class='action-btn'>Update</a>
                                            <a href='delete_admin.php?id=" . htmlspecialchars($row["admin_id"]) . "' class='action-btn delete-btn'>Delete</a>
                                        </td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align: center;'>No Admins Found</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center;'>Error fetching data</td></tr>";
                    }
                    $con->close();
                    ?>
                </table>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggle-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function showSection(section, element) {
            // Handle section visibility (if any section logic needs to be added)
        }

        document.getElementById("test").addEventListener(onclick, test());
        function test() {
            Swal.fire({
            title: "Good job!",
            text: "You clicked the button!",
            icon: "success"
            });
        }
    </script>
</body>
</html>
