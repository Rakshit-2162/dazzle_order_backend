<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];

$sqlQuery = "DELETE FROM retailer_category_table WHERE distributor_id = '$distributorId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}
?>