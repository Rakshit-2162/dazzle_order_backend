<?php
include "../connection.php";

$orderId = $_POST['order_id'];
$productId = $_POST['product_id'];
$qty = $_POST['qty'];
$size = $_POST['size'];

$sqlQuery = "INSERT INTO retailer_order_items SET
            order_id = '$orderId',
            product_id = '$productId',
            qty = '$qty',
            size = '$size'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}

?>