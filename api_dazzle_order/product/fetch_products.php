<?php
include "../connection.php";

$categoryId = $_POST['categoryId'];

$sqlQuery = "SELECT * FROM products_table WHERE categoryId = '$categoryId' AND isActive = true";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $productsRecord = [];
    while ($row = mysqli_fetch_array($result)) {
        $productsRecord[] = $row;
    }
    echo json_encode(array("success" => true, "productsRecord" => $productsRecord));
} else {
    echo json_encode(array("success" => false));
}

?>