<?php
include "../connection.php";

$order_item_json = file_get_contents('php://input');

$order_item = json_decode($order_item_json, true);

if (!$order_item) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format']);
    exit;
}

try {
    $order_id = intval($order_item['order_id']);
    $product_id = intval($order_item['product_id']);
    $newQty = intval($order_item['qty']);

    $sqlQuery = "UPDATE purchase_order_items
                SET qty = ?
                WHERE order_id = ? AND product_id = ?";

    $stmt = $connection->prepare($sqlQuery);
    $stmt->bind_param('iii', $newQty, $order_id, $product_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Data updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update data']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>