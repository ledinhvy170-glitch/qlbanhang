<?php
require "../db.php";

$id = $_POST['user_id'];
$sql = "DELETE FROM users WHERE user_id=$id";

echo $conn->query($sql) ? "success" : "error";
