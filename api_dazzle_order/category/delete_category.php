<?php
include "../connection.php";

$categoryId = $_POST['category_id'];
$categoryImagePath = $_POST['category_image_path'];

$sqlQuery = "DELETE FROM category_table WHERE categoryId = '$categoryId'";

$result = $connection->query($sqlQuery);

if ($result) {
    if (file_exists($categoryImagePath)) {
        if (unlink($categoryImagePath)) {
            echo json_encode(true);
        } else {
            echo json_encode(false);
        }
    }
} else {
    echo json_encode(false);
}

?>