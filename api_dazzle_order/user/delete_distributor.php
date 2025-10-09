<?php
include "../connection.php";

$userId = $_POST['user_id'];

$sqlQuery = "DELETE FROM user_table WHERE user_id = $userId";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(["success" =>true]);
} else {
    echo json_encode(["success" => false]);
}

?>