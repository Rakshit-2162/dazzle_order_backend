<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];

$sqlQuery = "SELECT * FROM user_table WHERE distributor_id = '$distributorId'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    echo json_encode(array("isFound" => true));
} else {
    echo json_encode(array("idFound" => false));
}
?>