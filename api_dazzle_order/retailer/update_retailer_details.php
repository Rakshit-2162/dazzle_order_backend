<?php
include "../connection.php";

$retailerId = $_POST['retailer_id'];
$retailerName = $_POST['retailer_name'];
$retailerShopName = $_POST['retailer_shop_name'];

$sqlQuery = "UPDATE retailers_table
            SET retailer_name = '$retailerName', retailer_shop_name = '$retailerShopName'
            WHERE retailer_id = '$retailerId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>