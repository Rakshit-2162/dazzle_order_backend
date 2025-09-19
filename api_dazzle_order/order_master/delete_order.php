<?php
include "../connection.php";

$orderNo = $_POST['order_no'];

$sqlQuery = "DELETE FROM order_master WHERE order_no = '$orderNo'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>