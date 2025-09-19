<?php 
include "../connection.php";

$title = $_POST['title'];
$showDistributor = $_POST['show_distributor'];
$showRetailer = $_POST['show_retailer'];
$image = $_FILES['image']['tmp_name'];
$imageName = $_POST['image_name'];

if (isset($image) && !empty($image)) {
    $imageData = addslashes(file_get_contents($image));

    $query = "INSERT INTO status (title, show_distributor, show_retailer, image, image_name) 
                VALUES ('$title', $showDistributor, $showRetailer,'$imageData', '$imageName')";

    if ($connection->query($query)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false, 'error' => $connection->error));
    }
} else {
    echo json_encode(array('success' => false, 'error' => 'Image file not found'));
}

?>