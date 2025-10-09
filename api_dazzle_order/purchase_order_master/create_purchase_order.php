<?php
include "../connection.php";

$distributor_id = $_POST['distributor_id'];
$total_qty = $_POST['total_qty'];
$remarks = $_POST['remarks'];
$status = $_POST['status'];
$dateTimestamp = $_POST['dateTimestamp'];

$sqlQuery = "INSERT INTO purchase_order_master SET
            distributor_id = '$distributor_id',
            total_qty = '$total_qty',
            remarks = '$remarks',
            status = '$status',
            dateTimestamp = '$dateTimestamp'";

$result = $connection->query($sqlQuery);

$inserted_order_id = $connection->insert_id;

if ($result) {
    echo json_encode(array('success' => true, 'order_id' => $inserted_order_id));
} else {
    echo json_encode(array('success' => false));
}
?>