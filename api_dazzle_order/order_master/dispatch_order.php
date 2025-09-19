<?php
include "../connection.php";

$orderId = $_POST['order_id'];
$isDispatched = $_POST['is_dispatched'];

$sqlQuery = "UPDATE order_master SET is_dispatched = $isDispatched WHERE order_id = '$orderId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}
?>