<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json; charset=UTF-8");
include_once(__DIR__ . '/db.php');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM danhmuc WHERE MaDM=$id";
        } else {
            $sql = "SELECT * FROM danhmuc";
        }
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($input['TenDM']);
        $sql = "INSERT INTO danhmuc (TenDM) VALUES ('$ten')";
        echo $conn->query($sql) ? "Thêm thành công" : "Lỗi: ".$conn->error;
        break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = intval($input['MaDM']);
        $ten = $conn->real_escape_string($input['TenDM']);
        $sql = "UPDATE danhmuc SET TenDM='$ten' WHERE MaDM=$id";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: ".$conn->error;
        break;

    case 'DELETE':
        $id = intval($_GET['id']);
        $sql = "DELETE FROM danhmuc WHERE MaDM=$id";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: ".$conn->error;
        break;
}
?>
