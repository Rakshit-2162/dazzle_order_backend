<?php
include "../connection.php";

$orderId = $_POST['order_id'];
$isPending = $_POST['is_pending'];
$isAccepted = $_POST['is_accepted'];

$sqlQuery = "UPDATE retailer_order_master 
            SET is_pending = $isPending, is_accepted = $isAccepted
            WHERE order_id = '$orderId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}
?>