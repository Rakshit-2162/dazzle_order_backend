<?php 
include "../connection.php";

$orderId = $_POST['order_id'];
$isDelivered = $_POST['is_delivered'];

$sqlQuery = "UPDATE order_master SET is_delivered = $isDelivered WHERE order_id = '$orderId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}
?>