<?php
include "../connection.php";

$orderNo = $_POST['order_no'];
$productId = $_POST['product_id'];
$qty = $_POST['qty'];
$size = $_POST['size'];

$sqlQuery = "INSERT INTO order_items SET 
            order_no = '$orderNo', 
            product_id = '$productId', 
            qty = '$qty', 
            size = '$size'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array("success" => true));
} else {
    echo json_encode(array("success" => false));
}
?>