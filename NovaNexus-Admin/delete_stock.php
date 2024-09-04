<?php
include "conn.php";

if (isset($_GET['id'])) {
    $customer_id = intval($_GET['id']);

    $sql_delete = "DELETE FROM stock WHERE stock_record_id = ?";
    $stmt = $con->prepare($sql_delete);
    $stmt->bind_param("i", $customer_id);

    if ($stmt->execute()) {
        echo "<script>alert('Customer deleted successfully.'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "<script>alert('Error deleting customer: " . $con->error . "'); window.location.href='admin_panel.php';</script>";
    }

    $stmt->close();
    $con->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin_panel.php';</script>";
}
?>
