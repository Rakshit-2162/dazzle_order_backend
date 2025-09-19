<?php
include "../connection.php";


$query = "SELECT * FROM status";
$stmt = $connection->prepare($query);
$stmt->execute();
$stmt->bind_result($id, $title, $showDistributor, $showRetailer, $imageDataArray, $imageName, $createdAt);

$statusRecord = array();
while ($stmt->fetch()) {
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

echo json_encode($statusRecord);

$stmt->close();
$connection->close();

?>