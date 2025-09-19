<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];
$userName = $_POST['user_name'];
$cityState = $_POST['city_state'];

$sqlQuery = "UPDATE user_table
            SET user_name = '$userName', city_state = '$cityState'
            WHERE distributor_id = '$distributorId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}
?>