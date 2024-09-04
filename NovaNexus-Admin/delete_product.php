<?php
include "conn.php";

// Set up exception handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    if (isset($_GET['id'])) {
        $product_id = intval($_GET['id']);

        $sql_delete = "DELETE FROM product WHERE product_id = ?";
        $stmt = $con->prepare($sql_delete);
        $stmt->bind_param("i", $product_id);

        if ($stmt->execute()) {
            // Check if any rows were affected
            if ($stmt->affected_rows > 0) {
                echo "<script>alert('Product deleted successfully.'); window.location.href='admin_panel.php';</script>";
            } else {
                echo "<script>alert('No such product found to delete.'); window.location.href='admin_panel.php';</script>";
            }
        } else {
            // This block will not be reached because exceptions will be thrown
        }

        $stmt->close();
    } else {
        echo "<script>alert('Invalid request.'); window.location.href='admin_panel.php';</script>";
    }
} catch (mysqli_sql_exception $e) {
    // Check for foreign key constraint error
    if ($e->getCode() == 1451) {
        echo "<script>alert('Cannot delete the product because it is referenced by other records.'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "<script>alert('Error deleting product: " . $e->getMessage() . "'); window.location.href='admin_panel.php';</script>";
    }
} finally {
    $con->close();
}
?>
