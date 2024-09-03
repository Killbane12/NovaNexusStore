<?php
// Include database connection
include 'conn.php';

// Check if the ID is set in the URL
if (!isset($_GET['id'])) {
    echo "No customer ID provided.";
    exit;
}

$customer_id = intval($_GET['id']);

// Fetch customer details
$sql = "SELECT customer_id, first_name, last_name FROM Customer WHERE customer_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Customer not found.";
    exit;
}

$customer = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    $new_password = $_POST['password_hash'];

    // Validate password
    if (empty($new_password)) {
        echo "Password cannot be empty.";
    } else {
        // Update password in the database
        $sql = "UPDATE customer SET password_hash = ? WHERE customer_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $new_password, $customer_id);

        if ($stmt->execute()) {
            // Use JavaScript to show alert and redirect
            echo "<script>
                    alert('Password updated successfully.');
                    window.location.href = 'admin_panel.php'; // Redirect to customer page
                  </script>";
        } else {
            echo "Error updating password: " . $con->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Customer Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #191919;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: #333;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #222;
            color: #fff;
        }

        .form-container input[type="submit"] {
            background-color: #090909;
            border: none;
            color: #fff;
            cursor: pointer;
        }

        .form-container input[type="submit"]:hover {
            background-color: #030303;
        }

        .form-container button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #444;
            color: #fff;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #030303;
        }

        .form-container h2 {
            margin-top: 0;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Update Password</h2>
        <form method="POST" action="">
            <label for="password_hash">New Password:</label>
            <input type="password_hash" id="password_hash" name="password_hash" required>
            <input type="submit" value="Update Password">
            <!-- Updated Cancel Button -->
            <button type="button" onclick="window.location.href='admin_panel.php';">Cancel</button>
        </form>
    </div>
</body>

</html>
