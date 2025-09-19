<?php 
include "../connection.php";

$order_id = $_POST['order_id'];

$sqlQuery = "SELECT * FROM retailer_order_items WHERE order_id = '$order_id'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $orderItemsRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $orderItemsRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'orderItemsRecord' => $orderItemsRecord));
} else {
    echo json_encode(array('success' => false));
}
?>