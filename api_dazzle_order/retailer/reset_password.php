<?php
include "../connection.php";

$retailerMobile = $_POST['retailer_mobile'];
$retailerPassword = md5($_POST['retailer_password']);

$sqlQuery = "UPDATE retailers_table
            SET retailer_password = '$retailerPassword'
            WHERE retailer_mobile = '$retailerMobile'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>