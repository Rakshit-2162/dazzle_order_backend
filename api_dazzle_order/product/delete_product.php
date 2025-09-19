<?php
include "../connection.php";

$productId = $_POST['productId'];
$productImagePath = $_POST['productImagePath'];

$sqlQuery = "DELETE FROM `products_table` WHERE productId = '$productId'";

$result = $connection->query($sqlQuery);

if ($result) {
    if (file_exists($productImagePath)) {
        if (unlink($productImagePath)) {
            echo json_encode(array("success" => true));
        } else {
            echo json_encode(array("deletePhoto" => false));
        }
    }
} else {
    echo json_encode(array("success" => false));
}
?>