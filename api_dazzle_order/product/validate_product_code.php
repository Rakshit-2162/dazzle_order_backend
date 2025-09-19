<?php
include "../connection.php";

$productCode = $_POST['productCode'];

$sqlQuery = "SELECT * FROM products_table WHERE productCode = '$productCode'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    echo json_encode(array("codeFound" => true));
} else {
    echo json_encode(array("codeFound" => false));
}

?>