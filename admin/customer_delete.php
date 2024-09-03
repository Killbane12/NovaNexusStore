<?php
include "conn.php";

if (isset($_GET['id'])) {
    $customer_id = intval($_GET['id']);

    // Start transaction
    $con->begin_transaction();

    try {
        // Delete related records from the cart_item table
        $sql_delete_cart_items = "DELETE FROM cart_item WHERE cart_id IN (SELECT cart_id FROM cart WHERE customer_id = ?)";
        $stmt_cart_items = $con->prepare($sql_delete_cart_items);
        $stmt_cart_items->bind_param("i", $customer_id);
        $stmt_cart_items->execute();
        $stmt_cart_items->close();

        // Delete related records from the cart table
        $sql_delete_cart = "DELETE FROM cart WHERE customer_id = ?";
        $stmt_cart = $con->prepare($sql_delete_cart);
        $stmt_cart->bind_param("i", $customer_id);
        $stmt_cart->execute();
        $stmt_cart->close();

        // Delete customer
        $sql_delete_customer = "DELETE FROM customer WHERE customer_id = ?";
        $stmt_customer = $con->prepare($sql_delete_customer);
        $stmt_customer->bind_param("i", $customer_id);
        $stmt_customer->execute();
        $stmt_customer->close();

        // Commit transaction
        $con->commit();

        echo "<script>alert('Customer deleted successfully.'); window.location.href='admin_panel.php';</script>";
    } catch (Exception $e) {
        // Rollback transaction in case of error
        $con->rollback();
        echo "<script>alert('Error deleting customer: " . $e->getMessage() . "'); window.location.href='admin_panel.php';</script>";
    }

    $con->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin_panel.php';</script>";
}
?>
