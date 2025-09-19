<?php
include "../connection.php";

$retailerId = $_POST['retailer_id'];

$sqlQuery = "SELECT * FROM retailers_table WHERE retailer_id = '$retailerId'";

$result = $connection->query($sqlQuery);

if ($result) {
    $retailerRecord = array();
    while ($row =mysqli_fetch_assoc($result)) {
        $retailerRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'retailerRecord' => $retailerRecord[0]));
} else {
    echo json_encode(array('success' => false));
}

?>