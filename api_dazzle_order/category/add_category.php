<?php
include "../connection.php";

$categoryId = $_POST['categoryId'];
$categoryName = $_POST['categoryName'];
$imageName = $_POST['imageName'];
$imageData = $_POST['imageData'];

$path = "../uploads/$imageName";

$sqlQuery = "INSERT INTO category_table SET 
                categoryId = '$categoryId', 
                categoryName = '$categoryName', 
                categoryImagePath = '$path'";

file_put_contents($path, base64_decode($imageData));

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array("success" => true));
} else {
    echo json_encode(array("success" => false));
}
?>