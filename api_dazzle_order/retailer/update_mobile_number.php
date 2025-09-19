<?php
include "../connection.php";

$retailerId = $_POST['retailer_id'];
$newNumber = $_POST['new_mobile'];

$sqlQuery = "UPDATE retailers_table 
            SET retailer_mobile = '$newNumber' 
            WHERE retailer_id = '$retailerId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>