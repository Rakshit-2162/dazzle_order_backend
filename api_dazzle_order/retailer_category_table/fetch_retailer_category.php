<?php
include "../connection.php";

$distributorId = $_POST['distributor_id'];

$sqlQuery = "SELECT * FROM retailer_category_table WHERE distributor_id = '$distributorId'";

$result = $connection->query($sqlQuery);

if ($result->num_rows > 0) {
    $categoryList = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categoryList[] = $row;
    }
    echo json_encode(array('success' => true, 'category_list' => $categoryList[0]));
} else {
    echo json_encode(array('success' => false));
}


?>