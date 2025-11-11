<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'db.php';

// Lấy phương thức từ request
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM donvitinh";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $TenDVT = $data["TenDVT"] ?? '';

        if (!empty($TenDVT)) {
            $sql = "INSERT INTO donvitinh (TenDVT) VALUES ('$TenDVT')";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Thêm đơn vị tính thành công"]);
            } else {
                echo json_encode(["error" => "Không thể thêm đơn vị tính"]);
            }
        } else {
            echo json_encode(["error" => "Thiếu dữ liệu TenDVT"]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $MaDVT = $data["MaDVT"] ?? '';
        $TenDVT = $data["TenDVT"] ?? '';

        if (!empty($MaDVT) && !empty($TenDVT)) {
            $sql = "UPDATE donvitinh SET TenDVT='$TenDVT' WHERE MaDVT='$MaDVT'";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Cập nhật thành công"]);
            } else {
                echo json_encode(["error" => "Không thể cập nhật"]);
            }
        } else {
            echo json_encode(["error" => "Thiếu dữ liệu"]);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $MaDVT = $data["MaDVT"] ?? '';

        if (!empty($MaDVT)) {
            $sql = "DELETE FROM donvitinh WHERE MaDVT='$MaDVT'";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Xóa thành công"]);
            } else {
                echo json_encode(["error" => "Không thể xóa"]);
            }
        } else {
            echo json_encode(["error" => "Thiếu mã đơn vị tính"]);
        }
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
        break;
}

$conn->close();
?>
