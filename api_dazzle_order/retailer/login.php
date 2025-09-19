<?php
include "../connection.php";

$distributor_id = $_POST['distributor_id'];
$retailer_mobile = $_POST['retailer_mobile'];
$retailer_pasword = md5($_POST['retailer_password']);

$sqlQuery = "SELECT * FROM retailers_table 
            WHERE distributor_id = '$distributor_id'
            AND retailer_mobile = '$retailer_mobile'
            AND retailer_password = '$retailer_pasword'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $retailerRecord = array();
    while ($row = $result->fetch_assoc()) {
        $retailerRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'retailerRecord' => $retailerRecord[0]));
} else {
    echo json_encode(array('success' => false));
}
?>