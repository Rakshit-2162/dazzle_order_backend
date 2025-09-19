<?php
include "../connection.php";

$retailer_id = $_POST['retailer_id'];

$sqlQuery = "SELECT * FROM retailer_order_master WHERE retailer_id = '$retailer_id' ORDER BY order_id DESC";

$result = $connection->query($sqlQuery);

if ($result) {
    $orderRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $orderRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'orderRecord' => $orderRecord));
} else {
    echo json_encode(array('success' => false));
}
?>