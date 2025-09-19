<?php
include "../connection.php";

$user_id = $_POST['user_id'];
$user_name = $_POST['user_name'];
$user_mobile = $_POST['user_mobile'];
$city_state = $_POST['city_state'];

$sqlQuery = "UPDATE user_table SET 
            user_name = '$user_name',
            user_mobile = '$user_mobile',
            city_state = '$city_state',
            WHERE user_id = '$user_id'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}

?>