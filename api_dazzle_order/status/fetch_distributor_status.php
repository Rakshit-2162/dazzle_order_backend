<?php
include "../connection.php";

$sqlQuery = "SELECT * FROM status WHERE show_distributor = true";

$result = $connection->prepare($sqlQuery);
$result->execute();
$result->bind_result($id, $title, $showDistributor, $showRetailer, $imageDataArray, $imageName, $createdAt);

if ($result) {
    
    $statusRecord = array();
    
    while ($result->fetch()) {
        $statusRecord[] = array(
            'id' => $id,
            'title' => $title,
            'show_distributor' => $showDistributor,
            'show_retailer' => $showRetailer,
            'image' => base64_encode($imageDataArray),
            'image_name' => $imageName,
            'created_at' => $createdAt
        );
    }
    echo json_encode(array('success' => true, 'statusRecord' => $statusRecord));
} else {
    echo json_encode(array('success' => false));
}

?>