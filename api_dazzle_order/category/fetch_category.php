<?php
include "../connection.php";

$sqlQuery = "SELECT * 
            FROM `category_table` 
            WHERE isActive = true 
            ORDER BY categoryId ASC";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $categoryRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $categoryRecord[] = $row;
    }
    echo json_encode(array("success" => true, "categoryRecord" => $categoryRecord));
} else {
    echo json_encode(array("success" => false));
}

?>