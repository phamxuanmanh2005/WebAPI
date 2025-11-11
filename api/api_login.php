<?php
header("Content-Type: application/json; charset=UTF-8");
include_once(__DIR__ . '/db.php');

$input = json_decode(file_get_contents("php://input"), true);
$user = $input['username'] ?? '';
$pass = $input['password'] ?? '';

$sql = "SELECT * FROM nhanvien WHERE TenDangNhap='$user' AND MatKhau='$pass'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo json_encode(["success" => true, "message" => "Đăng nhập thành công"]);
} else {
    echo json_encode(["success" => false, "message" => "Sai tài khoản hoặc mật khẩu"]);
}
?>
