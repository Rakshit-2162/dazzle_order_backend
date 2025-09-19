<?php
include "../connection.php";

$distributor_id = $_POST['distributor_id'];

$sqlQuery = "SELECT * FROM user_table WHERE distributor_id = '$distributor_id'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $distributorRecord = array();
    while ($row = $result->fetch_assoc()) {
        $distributorRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'distributorRecord' => $distributorRecord[0]));
} else {
    echo json_encode(array('success' => false));
}

?>