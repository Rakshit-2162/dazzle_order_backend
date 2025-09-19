<?php 
include "../connection.php";

$retailer_mobile = $_POST['retailer_mobile'];

$sqlQuery = "SELECT * FROM retailers_table WHERE retailer_mobile = '$retailer_mobile'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    echo json_encode(array('mobileFound' => true));
} else {
    echo json_encode(array('mobileFound' => false));
}
?>