<?php
include "../connection.php";

$categoryId = $_POST['categoryId'];

$sqlQuery = "SELECT * FROM category_table WHERE categoryId = '$categoryId'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    echo json_encode(array("idFound" => true));
} else {
    echo json_encode(array("idFound" => false));
}

?>