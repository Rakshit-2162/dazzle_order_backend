<?php
include "../connection.php";

$orderId = $_POST['order_id'];

$sqlQuery = "DELETE FROM retailer_order_master WHERE order_id = '$orderId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>