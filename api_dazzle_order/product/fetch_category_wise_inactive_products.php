<?php
include "../connection.php";

$categoryId = $_POST['category_id'];

$sqlQuery = "SELECT productId FROM products_table WHERE categoryId = '$categoryId' AND isActive = 0";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true, 'inactiveRows' => $result->num_rows));
} else {
    echo json_encode(array('success' => false));
}

?>