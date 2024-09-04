<?php
include "conn.php";

if (isset($_GET['id'])) {
    $category_id = intval($_GET['id']);

    // Start a transaction
    $con->begin_transaction();

    try {
        // Check if there are any products associated with this category
        $sql_check = "SELECT COUNT(*) AS product_count FROM product WHERE category_id = ?";
        $stmt_check = $con->prepare($sql_check);
        $stmt_check->bind_param("i", $category_id);
        $stmt_check->execute();
        $stmt_check->bind_result($product_count);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($product_count > 0) {
            // Rollback transaction and notify the user
            $con->rollback();
            echo "<script>alert('Cannot delete this category. It is associated with one or more products.'); window.location.href='admin_panel.php';</script>";
        } else {
            // Proceed with deleting the category
            $sql_delete = "DELETE FROM category WHERE category_id = ?";
            $stmt_delete = $con->prepare($sql_delete);
            $stmt_delete->bind_param("i", $category_id);
            
            if ($stmt_delete->execute()) {
                if ($stmt_delete->affected_rows > 0) {
                    // Commit transaction
                    $con->commit();
                    echo "<script>alert('Category deleted successfully.'); window.location.href='admin_panel.php';</script>";
                } else {
                    // Rollback transaction and notify the user
                    $con->rollback();
                    echo "<script>alert('Category not found.'); window.location.href='admin_panel.php';</script>";
                }
            } else {
                // Rollback transaction and notify the user
                $con->rollback();
                echo "<script>alert('Error deleting category: " . $con->error . "'); window.location.href='admin_panel.php';</script>";
            }

            $stmt_delete->close();
        }
    } catch (Exception $e) {
        // Rollback transaction in case of an exception
        $con->rollback();
        echo "<script>alert('Exception occurred: " . $e->getMessage() . "'); window.location.href='admin_panel.php';</script>";
    }

    $con->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin_panel.php';</script>";
}
?>
