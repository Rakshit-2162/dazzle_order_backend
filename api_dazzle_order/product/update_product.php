<?php
include "../connection.php";

$productId = $_POST['product_id'];

$productName = $_POST['product_name'];
$productSize = $_POST['product_size'];
$isActive = $_POST['isActive'];

$sqlQuery = "UPDATE products_table 
            SET productName = '$productName', productSize = '$productSize', isActive = $isActive
            WHERE productId = '$productId' ";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array("success" => true));
} else {
    echo json_encode(array("success" => false));
}
?>