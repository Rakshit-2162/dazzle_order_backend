<?php 
include "../connection.php";

$categoryId = $_POST['category_id'];
$isActive = $_POST['is_active'];

$sqlQuery = "UPDATE category_table SET isActive = $isActive WHERE categoryId = '$categoryId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}


?>