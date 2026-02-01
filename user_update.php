<?php
require "../db.php";

$id = $_POST['user_id'];
$username = $_POST['username'];
$role_id = $_POST['role_id'];

if (!empty($_POST['password'])) {
    $password = md5($_POST['password']);
    $sql = "UPDATE users 
            SET username='$username', password='$password', role_id='$role_id'
            WHERE user_id=$id";
} else {
    $sql = "UPDATE users 
            SET username='$username', role_id='$role_id'
            WHERE user_id=$id";
}

echo $conn->query($sql) ? "success" : $conn->error;
