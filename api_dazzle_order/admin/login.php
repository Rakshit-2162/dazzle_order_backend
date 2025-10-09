<?php
include "../connection.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$adminEmail = $_POST['admin_email'];
$adminPassword = md5($_POST['admin_password']);

$sqlQuery = "SELECT * FROM admin_table WHERE admin_email = '$adminEmail' AND admin_password = '$adminPassword'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $adminRecord = array();
    while ($rowFound = $result->fetch_assoc()) {
        $adminRecord[] = $rowFound;
    }
    echo json_encode(array("success" => true, "adminRecord" => $adminRecord[0]));
} else {
    echo json_encode(array("success" => false));
}
?>