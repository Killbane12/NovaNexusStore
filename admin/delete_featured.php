<?php
include "conn.php";

if (isset($_GET['id'])) {
    $featured_id = intval($_GET['id']);

    // Start a transaction
    $con->begin_transaction();

    try {
        // Check if the featured item exists
        $sql_check = "SELECT COUNT(*) AS item_count FROM featured_items WHERE featured_id = ?";
        $stmt_check = $con->prepare($sql_check);
        $stmt_check->bind_param("i", $featured_id);
        $stmt_check->execute();
        $stmt_check->bind_result($item_count);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($item_count == 0) {
            // Rollback transaction and notify the user
            $con->rollback();
            echo "<script>alert('Featured item not found.'); window.location.href='admin_panel.php';</script>";
        } else {
            // Proceed with deleting the featured item
            $sql_delete = "DELETE FROM featured_items WHERE featured_id = ?";
            $stmt_delete = $con->prepare($sql_delete);
            $stmt_delete->bind_param("i", $featured_id);

            if ($stmt_delete->execute()) {
                if ($stmt_delete->affected_rows > 0) {
                    // Commit transaction
                    $con->commit();
                    echo "<script>alert('Featured item deleted successfully.'); window.location.href='admin_panel.php';</script>";
                } else {
                    // Rollback transaction and notify the user
                    $con->rollback();
                    echo "<script>alert('Failed to delete the featured item.'); window.location.href='admin_panel.php';</script>";
                }
            } else {
                // Rollback transaction and notify the user
                $con->rollback();
                echo "<script>alert('Error deleting featured item: " . $con->error . "'); window.location.href='admin_panel.php';</script>";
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
