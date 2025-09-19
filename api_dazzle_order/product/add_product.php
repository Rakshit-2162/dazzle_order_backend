<?php
include "../connection.php";

$categoryId = $_POST['categoryId'];
$categoryName = $_POST['categoryName'];
$productName = $_POST['productName'];
$productCode = $_POST['productCode'];
$productSize = $_POST['productSize'];
$imageName = $_POST['imageName'];
$imageData = $_POST['imageData'];

$path = "../uploads_products/$imageName";

$sqlQuery = "INSERT INTO products_table SET 
                categoryId = '$categoryId',
                categoryName = '$categoryName',
                productName = '$productName',
                productCode = '$productCode',
                productSize = '$productSize',
                productImagePath = '$path'";

file_put_contents($path, base64_decode($imageData));

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array("success" => true));
} else {
    echo json_encode(array("success" => false));
}

?>