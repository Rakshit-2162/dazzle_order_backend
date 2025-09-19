<?php
include "../connection.php";

$adminId = $_POST['admin_id'];

$sqlQuery = "SELECT * FROM admin_table WHERE admin_id = '$adminId'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $adminRecord = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $adminRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'adminRecord' => $adminRecord[0]));
} else {
    echo json_encode(array('success' => false));
}

?>