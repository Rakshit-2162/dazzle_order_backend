<?php
include "../connection.php";

if (!isset($_POST['order_items'])) {
    echo json_encode(['status' => 'error', 'message' => 'No order items provided']);
    exit;
}

$order_items_json = $_POST['order_items'];

$order_items = json_decode($order_items_json, true);

if (!$order_items || !is_array($order_items)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format']);
    exit;
}

try {
    $connection->begin_transaction();

    foreach ($order_items as $item) {
        $order_id = intval($item['order_id']);
        $product_id = intval($item['product_id']);
        $qty = intval($item['qty']);

        $stmt = $connection->prepare("SELECT qty FROM purchase_order_items WHERE order_id=? AND product_id=?");
        $stmt->bind_param('ii', $order_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            // Update existing qty
            $newQty = $row['qty'] + $qty;
            $update = $connection->prepare("UPDATE purchase_order_items SET qty=? WHERE order_id=? AND product_id=?");
            $update->bind_param('iii', $newQty, $order_id, $product_id);
            $update->execute();
        } else {
            // Insert new item
            $insert = $connection->prepare("INSERT INTO purchase_order_items (order_id, product_id, qty) VALUES (?, ?, ?)");
            $insert->bind_param('iii', $order_id, $product_id, $qty);
            $insert->execute();
        }
    }

    $connection->commit();

    echo json_encode(['status' => 'success', 'message' => 'Order item(s) added successfully']);
} catch (Exception $e) {
    $connection->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>