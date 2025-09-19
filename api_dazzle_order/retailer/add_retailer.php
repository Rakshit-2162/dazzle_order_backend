<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];
$retailerName = $_POST['retailer_name'];
$retailerMobile = $_POST['retailer_mobile'];
$retailerShopName = $_POST['retailer_shop_name'];
$retailerPassword = md5($_POST['retailer_password']);

$sqlQuery = "INSERT INTO retailers_table
            SET distributor_id = '$distributorId',
            retailer_name = '$retailerName',
            retailer_mobile = '$retailerMobile',
            retailer_shop_name = '$retailerShopName',
            retailer_password = '$retailerPassword'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}

?>