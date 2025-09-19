<?php
include "../connection.php";

$retailer_id = $_POST['retailer_id'];

$sqlQuery = "DELETE FROM retailers_table WHERE retailer_id = $retailer_id";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>