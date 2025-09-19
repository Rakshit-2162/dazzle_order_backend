<?php
include "../connection.php";

$distributor_id = $_POST['distributor_id'];

$sqlQuery = "SELECT * FROM retailers_table 
            WHERE distributor_id = '$distributor_id'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $retailersRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $retailersRecord[] = $row;
    }
    echo json_encode(array('success' => true, 'retailersRecord' => $retailersRecord));
} else {
    echo json_encode(array('success' => false));
}

?>