<?php
include "../connection.php";

$sqlQuery = "SELECT * FROM products_table WHERE isActive = false";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $inactiveProducts = [];
    while($row = mysqli_fetch_array($result)) {
        $inactiveProducts[] = $row;
    }
    echo json_encode(array('success' => true, 'inactiveProducts' => $inactiveProducts));
} else {
    echo json_encode(array('success' => false));
}

?>