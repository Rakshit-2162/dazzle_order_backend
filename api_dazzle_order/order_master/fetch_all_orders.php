<?php
include '../connection.php';

$sqlQuery  = "SELECT * FROM order_master ORDER BY order_id DESC";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $orderRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $orderRecord[] = $row;
    }
    echo json_encode(array("success" => true, "orderRecord"=>$orderRecord));
} else {
    echo json_encode(array("success" => false));
}
?>