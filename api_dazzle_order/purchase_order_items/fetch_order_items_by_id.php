<?php
include "../connection.php";

if (!isset($_GET['order_id'])) {
    echo json_encode(['success' => false, 'error' => 'order_id is required']);
    exit;
}

$order_id = (int) $_GET['order_id'];

$sqlQuery = "SELECT 
            poi.order_id, poi.product_id, poi.qty,
            p.productId, p.categoryId, p.categoryName, p.productName, p.productCode, p.productSize, p.productImagePath, p.isActive, p.createdDate
            from purchase_order_items poi
            LEFT JOIN products_table p
            ON poi.product_id = p.productId
            WHERE poi.order_id = $order_id
            ORDER BY p.productCode";

$result = $connection->query($sqlQuery);

if ($result) {
    $orderItemsRecord = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $orderItemsRecord[] = [
            'order_id' => (int)$row['order_id'],
            'product_id' => (int)$row['product_id'],
            'qty' => (int)$row['qty'],
            'product' => $row['productId'] ? [
                'productId' => (int)$row['productId'],
                'categoryId' => (int)$row['categoryId'],
                'categoryName' => $row['categoryName'],
                'productName' => $row['productName'],
                'productCode' => $row['productCode'],
                'productSize' => $row['productSize'],
                'productImagePath' => $row['productImagePath'],
                'isActive' => $row['isActive'],
                'createdDate' => $row['createdDate'],
            ] : null,
        ];
    }
    echo json_encode(['success' => true, 'orderItemsRecord' => $orderItemsRecord]);
} else {
    echo json_encode( ['success' => false, 'error' => $connection->error]);
}

?>