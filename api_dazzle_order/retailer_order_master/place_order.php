<?php
include "../connection.php";

$order_id = $_POST['order_id'];
$distributor_id = $_POST['distributor_id'];
$retailer_id = $_POST['retailer_id'];
$retailer_name = $_POST['retailer_name'];
$retailer_mobile = $_POST['retailer_mobile'];
$retailer_shop_name = $_POST['retailer_shop_name'];
$total_qty = $_POST['total_qty'];
$remark = $_POST['remark'];
$isPnding = $_POST['is_pending'];
$isAccepted = $_POST['is_accepted'];
$order_date = $_POST['order_date'];

$sqlQuery = "INSERT INTO retailer_order_master SET
            distributor_id = '$distributor_id',
            retailer_id = '$retailer_id',
            retailer_name = '$retailer_name',
            retailer_mobile = '$retailer_mobile',
            retailer_shop_name = '$retailer_shop_name',
            total_qty = '$total_qty',
            remark = '$remark',
            is_pending = $isPnding,
            is_accepted = $isAccepted,
            order_date = '$order_date' ";

$result = $connection->query($sqlQuery);

$inserted_order_id = $connection->insert_id;

if ($result) {
    echo json_encode(array('success' => true, 'order_id' => $inserted_order_id));
} else {
    echo json_encode(array('success' => false));
}

?>