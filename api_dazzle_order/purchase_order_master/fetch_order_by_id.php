<?php
include "../connection.php";

// Check if order_id is provided
if (!isset($_GET['order_id'])) {
    echo json_encode(['success' => false, 'error' => 'order_id is required']);
    exit;
}

$order_id = (int)$_GET['order_id'];

// SQL query: join purchase_order_master with user_table
$sqlQuery = "
  SELECT 
    pom.order_id, pom.distributor_id, pom.total_qty, pom.remarks, pom.status, pom.dateTimestamp,
    u.user_id, u.user_name, u.user_mobile, u.user_company_name, u.city_state, u.user_password
  FROM purchase_order_master pom
  LEFT JOIN user_table u 
    ON pom.distributor_id = u.distributor_id
  WHERE pom.order_id = $order_id
  LIMIT 1
";

$result = $connection->query($sqlQuery);

if ($result && $row = mysqli_fetch_assoc($result)) {
    $orderRecord = [
        "order_id"       => (int)$row["order_id"],
        "distributor_id" => $row["distributor_id"],
        "total_qty"      => (int)$row["total_qty"],
        "remarks"        => $row["remarks"],
        "status"         => $row["status"],
        "dateTimestamp"  => $row["dateTimestamp"],

        "distributor" => $row["user_id"] ? [
            "user_id"           => (int)$row["user_id"],
            "distributor_id"    => $row["distributor_id"],
            "user_name"         => $row["user_name"],
            "user_mobile"       => $row["user_mobile"],
            "user_company_name" => $row["user_company_name"],
            "user_password"     => $row["user_password"],
            "city_state"        => $row["city_state"],
        ] : null,
    ];

    echo json_encode(['success' => true, 'orderRecord' => $orderRecord]);
} else {
    echo json_encode(['success' => false, 'error' => 'Order not found']);
}
?>
