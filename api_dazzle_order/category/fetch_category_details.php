<?php
include "../connection.php";

$categoryList = $_POST['category_list'];

$categoryIds = explode(",", $categoryList);

$categories = array();

foreach ($categoryIds as $id) {
    $sqlQuery = "SELECT * FROM category_table WHERE categoryId = '$id' AND isActive = true";
    $result = $connection->query($sqlQuery);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $categories[] = $row;
    }
}

echo json_encode(array('category_details' => $categories));


?>