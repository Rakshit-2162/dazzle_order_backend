<?php
include "../connection.php";
$adminEmail = $_POST['admin_email'];

$sqlQuery = "SELECT * FROM admin_table WHERE admin_email = '$adminEmail'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    echo json_encode(array("emailFound" => true));
} else {
    echo json_encode(array("emailFound" => false));
}

?>