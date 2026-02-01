<?php

//die("FILE USER_ADD.PHP DANG CHAY");

require "../db.php";

$username = $_POST['username'];
$password = md5($_POST['password']);
$role_id  = $_POST['role_id'];

$sql = "INSERT INTO users (username, password, role_id)
        VALUES ('$username', '$password', '$role_id')";

echo $conn->query($sql) ? "success" : $conn->error;
