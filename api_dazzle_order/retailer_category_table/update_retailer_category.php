<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];
$categoryList = $_POST['category_list'];

$sqlQuery = "UPDATE retailer_category_table
            SET category_list = '$categoryList'
            WHERE distributor_id = '$distributorId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}


?>