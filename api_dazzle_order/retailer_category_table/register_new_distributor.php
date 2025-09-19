<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];
$categoryList = $_POST['category_list'];

$sqlQuery = "INSERT INTO retailer_category_table 
            SET distributor_id = '$distributorId', category_list = '$categoryList'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>