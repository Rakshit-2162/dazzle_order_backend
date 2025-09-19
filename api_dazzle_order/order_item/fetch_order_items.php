<?php 
include "../connection.php";

$orderNo = $_POST['order_no'];

$sqlQuery = "SELECT * FROM order_items WHERE order_no = '$orderNo'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $orderItemsRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $orderItemsRecord[] = $row;
    }
    echo json_encode(array("success" => true, "orderItemsRecord"=> $orderItemsRecord));
} else {
    echo json_encode(array("success" => false));
}

?>