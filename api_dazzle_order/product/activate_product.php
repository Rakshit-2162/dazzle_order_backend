<?php
include "../connection.php";

$productId = $_POST['product_id'];
$isActive = $_POST['is_active'];

$sqlQuery = "UPDATE products_table 
            SET isActive = $isActive
            WHERE productId = '$productId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>