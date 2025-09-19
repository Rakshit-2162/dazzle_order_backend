<?php
include "../connection.php";

$sqlQuery = "DELETE FROM status WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)";

$result = $connection->query($sqlQuery);

if ($result) {
    echo json_encode(true);
} else {
    echo json_encode(false);
}


?>