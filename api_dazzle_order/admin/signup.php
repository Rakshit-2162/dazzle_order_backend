<?php
include '../connection.php';

$adminName = $_POST['admin_name'];
$adminEmail = $_POST['admin_email'];
$adminPassword = md5($_POST['admin_password']);

$sqlQuery = "INSERT INTO admin_table SET admin_name = '$adminName', admin_email = '$adminEmail', admin_password = '$adminPassword'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array("success" => true));
} else {
    echo json_encode(array("success" => false));
}
?>