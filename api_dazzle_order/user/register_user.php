<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];
$userName = $_POST['user_name'];
$userMobile = $_POST['user_mobile'];
$userCompanyName = $_POST['user_company_name'];
$userPassword = md5($_POST['user_password']);
$cityState = $_POST['city_state'];

$sqlQuery = "INSERT INTO user_table
            SET 
            distributor_id = '$distributorId',
            user_name = '$userName', 
            user_mobile = '$userMobile', 
            user_password = '$userPassword', 
            user_company_name = '$userCompanyName',
            city_state = '$cityState'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(array("success" => true, "message" => "Distributor created successfully"));
} else {
    echo json_encode(array("success" => false, "message" => "Error creating distributor"));
}
?>