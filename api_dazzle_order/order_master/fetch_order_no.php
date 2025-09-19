<?php
include "../connection.php";

$user_id = $_POST['user_id'];

$sqlQuery = "SELECT order_no FROM order_master WHERE user_id = '$user_id' ORDER BY order_no ASC";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $orderNoRecord = [];
    while($row = mysqli_fetch_array($result)) {
        $orderNoRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'orderNoRecord' => $orderNoRecord));
} else {
    echo json_encode(array('success' => false));
}
 
?>