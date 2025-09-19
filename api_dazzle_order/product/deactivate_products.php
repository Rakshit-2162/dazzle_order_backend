<?php 
include "../connection.php";

$categoryId = $_POST['category_id'];
$isActive = $_POST['is_active'];

$inactiveProductQuery = "UPDATE products_table SET isActive = $isActive WHERE categoryId = '$categoryId'";

$productResult = $connection->query($inactiveProductQuery);

if ($productResult) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}
?>