<?php
include "../connection.php";

$order_id = intval($_POST['order_id']);

if (!$order_id) {
    echo json_encode(['status' => 'error', 'message' => 'Order ID required']);
    exit;
}

try {
    $sqlQuery = "DELETE FROM purchase_order_master
                WHERE order_id = ?";

    $stmt = $connection->prepare($sqlQuery);
    $stmt->bind_param('i', $order_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Order deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'error' => 'Failed to delete order']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>