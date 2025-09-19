<?php
include "../connection.php";

$id = $_POST['status_id'];

$sqlQuery = "DELETE FROM status WHERE id = '$id'";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>