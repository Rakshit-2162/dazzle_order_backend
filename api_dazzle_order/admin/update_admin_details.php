<?php
include "../connection.php";

$adminId = $_POST['admin_id'];
$adminName = $_POST['admin_name'];
$adminEmail = $_POST['admin_email'];

$sqlQuery = "UPDATE admin_table
            SET admin_name = '$adminName', admin_email = '$adminEmail'
            WHERE admin_id = '$adminId'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>