<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qlbanhang";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất b��i: " . $conn->connect_error);
}

mysqli_set_charset($conn, "utf8");
// ⚠️ Bỏ dòng này để không in ra khi gọi API
// echo "Kết nối thành công";
?>
