<?php
include "../connection.php";

$sqlQuery = "SELECT * FROM user_table";

$result = $connection->query($sqlQuery);

if ($result) {
    $userRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $userRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'userRecord' => $userRecord));
} else {
    echo json_encode(array('success' => false));
}

?>