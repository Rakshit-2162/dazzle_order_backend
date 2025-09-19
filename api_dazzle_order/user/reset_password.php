<?php
include "../connection.php";

$userMobile = $_POST['user_mobile'];
$userPassword = md5($_POST['user_password']);

$sqlQuery = "UPDATE user_table
            SET user_password = '$userPassword'
            WHERE user_mobile = '$userMobile'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>