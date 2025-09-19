<?php
include "../connection.php";

$orderId = $_POST['order_id'];
$isPending = $_POST['is_pending'];
$acceptedBy = $_POST['accepted_by'];
$isAccepted = $_POST['is_accepted'];

$sqlQuery = "UPDATE order_master 
            SET is_pending = $isPending, is_accepted = $isAccepted, accepted_by = '$acceptedBy'
            WHERE order_id = '$orderId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}
?>