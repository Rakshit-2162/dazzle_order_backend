<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];
$newMobile = $_POST['new_mobile'];

$sqlQuery = "UPDATE user_table SET user_mobile = '$newMobile' WHERE distributor_id = '$distributorId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>