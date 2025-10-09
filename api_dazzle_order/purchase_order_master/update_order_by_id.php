<?php
include "../connection.php";

$order_master_json = file_get_contents("php://input");

$order_master = json_decode($order_master_json, true);

if (!$order_master) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format']);
    exit;
}

try {
    $order_id = intval($order_master['order_id']);
    $distributor_id = $order_master['distributor_id'];
    $remarks = $order_master['remarks'];

    $sqlQuery = "UPDATE purchase_order_master
                SET distributor_id = ?, remarks = ?
                WHERE order_id = ?";

    $stmt = $connection->prepare($sqlQuery);
    $stmt->bind_param('ssi', $distributor_id, $remarks, $order_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Order details updated successully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update the order data']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>