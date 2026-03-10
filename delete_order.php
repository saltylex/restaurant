<?php


require_once 'db_connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?message=Invalid order ID!");
    exit();
}

$order_id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header("Location: index.php?message=Order deleted successfully!");
    } else {
        header("Location: index.php?message=Order not found!");
    }
} else {
    header("Location: index.php?message=Error deleting order: " . urlencode($conn->error));
}

$stmt->close();
$conn->close();
exit();
?>
