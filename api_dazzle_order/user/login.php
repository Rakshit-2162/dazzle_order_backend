<?php
include "../connection.php";

$userMobile = $_POST['user_mobile'];
$userPassword = md5($_POST['user_password']);

$sqlQuery = "SELECT * FROM user_table WHERE user_mobile = '$userMobile' AND user_password = '$userPassword'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $userRecord = array();
    while ($rowFound = $result->fetch_assoc()) {
        $userRecord[] = $rowFound;
    }
    echo json_encode(array("success"=> true, "userRecord" => $userRecord[0]));
} else {
    echo json_encode(array("success" => false));
}
?>