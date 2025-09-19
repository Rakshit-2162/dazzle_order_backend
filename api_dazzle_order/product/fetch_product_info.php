<?php

include "../connection.php";

$productId = $_POST['product_id'];

$sqlQuery = "SELECT * FROM products_table WHERE productId = $productId AND isActive = true";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $productInfo = [];
    while ($row = $result->fetch_assoc()) {
        $productInfo[] = $row;
    }
    echo json_encode(array("success" => true, "productInfo" => $productInfo));
} else {
    echo json_encode(array("success" => false));
}
?>