<?php
include "../connection.php";

$orderId = $_POST['order_id'];
$orderNo = $_POST['order_no'];
$userId = $_POST['user_id'];
$userName = $_POST['user_name'];
$userMobile = $_POST['user_mobile'];
$userCompanyName = $_POST['user_company_name'];
$userCityState = $_POST['user_city_state'];
$totalQty = $_POST['total_qty'];
$remark = $_POST['remark'];
$isPending = $_POST['is_pending'];
$isAccepted = $_POST['is_accepted'];
$isDispatched = $_POST['is_dispatched'];
$isDelivered = $_POST['is_delivered'];
$acceptedBy = $_POST['accepted_by'];
$orderDate = $_POST['order_date'];

$sqlQuery = "INSERT INTO order_master SET
            order_no = '$orderNo',
            user_id = '$userId',
            user_name = '$userName',
            user_mobile = '$userMobile',
            user_company_name = '$userCompanyName',
            user_city_state = '$userCityState',
            total_qty = '$totalQty',
            remark = '$remark',
            is_pending = $isPending,
            is_accepted = $isAccepted,
            is_dispatched = $isDispatched,
            is_delivered = $isDelivered,
            accepted_by = '$acceptedBy',
            order_date = '$orderDate' ";

$result = $connection->query($sqlQuery);


if ($result) {
    echo json_encode(array("success" => true));
} else {
    echo json_encode(array("success" => false));
}
?>