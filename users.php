<?php
require "../db.php";

$limit = 5; // số user mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = $page < 1 ? 1 : $page;
$start = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : "";

// đếm tổng user (có search)
$sqlTotal = "SELECT COUNT(*) AS total 
             FROM users 
             WHERE username LIKE '%$search%'";
$total = $conn->query($sqlTotal)->fetch_assoc()['total'];

// lấy user theo trang
$sql = "SELECT user_id, username, role_id 
        FROM users 
        WHERE username LIKE '%$search%'
        LIMIT $start, $limit";

$result = $conn->query($sql);

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

// trả JSON cho JS
echo json_encode([
    "users" => $users,
    "total" => $total,
    "limit" => $limit
]);
