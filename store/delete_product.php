<?php
include "conn.php";

// Check if the connection is established
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id']; // Use $product_id to match your database schema
    $deleteConfirmed = isset($_GET['confirm']) && $_GET['confirm'] == "yes";

    if ($deleteConfirmed) {
        $sql = "DELETE FROM product WHERE product_id = ?";

        if ($stmt = $con->prepare($sql)) {
            $stmt->bind_param("i", $product_id); // Bind the $product_id

            // Try to execute the statement and catch any exceptions
            try {
                if ($stmt->execute()) {
                    echo "<script>alert('Record deleted successfully!'); window.location.href = 'admin_panel.php';</script>";
                } else {
                    throw new Exception($stmt->error);
                }
            } catch (Exception $e) {
                // Handle the exception by displaying the error in an alert box
                $errorMessage = $e->getMessage();
                echo "<script>alert('Error deleting record: $errorMessage'); window.location.href = 'admin_panel.php';</script>";
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "<script>alert('Error preparing statement: " . $con->error . "'); window.location.href = 'admin_panel.php';</script>";
        }

        // Close the connection
        $con->close();
    } else {
        echo "<script>
            if (confirm('Are you sure you want to delete this record?')) {
                window.location.href = 'delete_product.php?id=$product_id&confirm=yes';
            } else {
                window.location.href = 'admin_panel.php#';
            }
        </script>";
    }
} else {
    echo "<script>alert('Invalid request: product ID is missing.'); window.location.href='admin_panel.php';</script>";
}
?>
