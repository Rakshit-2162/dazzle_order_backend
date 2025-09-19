<?php
include "../connection.php";

$categoryId = $_POST['category_id'];

$productImageQuery = "SELECT productImagePath FROM products_table WHERE categoryId = '$categoryId'";
$productResult = $connection->query($productImageQuery);

$imagePathList = [];
if ($productResult->num_rows > 0) {
    while ($row = mysqli_fetch_array($productResult)) {
        $imagePathList[] = $row['productImagePath'];
    }
    foreach ($imagePathList as $imagePath) {
        if (file_exists($imagePath)) {
          unlink($imagePath);
        } else {
          echo json_encode(false);
        }
    }

    $sqlQuery = "DELETE FROM products_table WHERE categoryId = '$categoryId'";
    $result = $connection->query($sqlQuery);
    
    if ($result) {
        echo json_encode(true);
    } else {
        echo json_encode(false);
    }
} else {
    echo json_encode(true);
}

?>