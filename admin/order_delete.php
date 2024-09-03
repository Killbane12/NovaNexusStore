<?php
include "conn.php";

if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);

    $sql_delete = "DELETE FROM Order_Item WHERE order_item_id = ?";
    $stmt = $con->prepare($sql_delete);
    
    if ($stmt === false) {
        error_log("Error preparing statement: " . $con->error);
        echo "<script>alert('Error preparing statement.'); window.location.href='admin_panel.php';</script>";
        exit;
    }

    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        echo "<script>alert('Order deleted successfully.'); window.location.href='admin_panel.php';</script>";
    } else {
        error_log("Error executing statement: " . $stmt->error);
        echo "<script>alert('Error deleting order: " . htmlspecialchars($stmt->error) . "'); window.location.href='admin_panel.php';</script>";
    }

    $stmt->close();
    $con->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin_panel.php';</script>";
}
?>
