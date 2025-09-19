<?php
include "../connection.php";

$adminEmail = $_POST['admin_email'];
$adminPassword = md5($_POST['admin_password']);

$sqlQuery = "UPDATE admin_table
            SET admin_password = '$adminPassword'
            WHERE admin_email = '$adminEmail'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>