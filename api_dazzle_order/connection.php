<?php
$serverHost = "localhost";
$user = "root";
$password = "";
$database = "new_dazzle_order";

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Origin: *");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$connection = new mysqli($serverHost, $user, $password, $database);

date_default_timezone_set("Asia/Kolkata");
$connection->query("SET time_zone = '+05:30'");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// ------ PURCHASE ORDER MASTER TABLE ------
$createPurchaseOrderMasterTable = "
CREATE TABLE IF NOT EXISTS purchase_order_master (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    distributor_id VARCHAR(20) NOT NULL,
    total_qty INT DEFAULT 0,
    remarks TEXT,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    dateTimestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (distributor_id) REFERENCES user_table(distributor_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";
if ($connection->query($createPurchaseOrderMasterTable) === false) {
    echo "Error creating purchase_order_master table...!";
}

// ------ CREATE PURCHASE ORDER ITEMS TABLE -----
$createPurchaseOrderItemsTable = "
CREATE TABLE IF NOT EXISTS purchase_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT,
    FOREIGN KEY (order_id) REFERENCES purchase_order_master(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products_table(productId)
) ENGINE=InnoDB;
";
if ($connection->query($createPurchaseOrderItemsTable) === false) {
    echo "Error creating purchase_order_items table";
}

?>