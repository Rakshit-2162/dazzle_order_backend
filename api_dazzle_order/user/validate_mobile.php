<?php
include "../connection.php";

$user_mobile = $_POST['user_mobile'];

$sqlQuery = "SELECT * FROM user_table WHERE user_mobile = '$user_mobile'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    echo json_encode(array("mobileFound" => true));
} else {
    echo json_encode(array("mobileFound" => false));
}
?>