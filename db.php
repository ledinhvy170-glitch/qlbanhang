<?php
$conn = new mysqli("localhost", "root", "", "qlbanhang");

if ($conn->connect_error) {
    die("Kết nối CSDL lỗi");
}

$conn->set_charset("utf8");
