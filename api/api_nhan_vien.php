<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM nhanvien";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        echo json_encode($rows, JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $HoTen = $data["HoTen"] ?? '';
        $GioiTinh = $data["GioiTinh"] ?? '';
        $NgaySinh = $data["NgaySinh"] ?? '';
        $NgayVL = $data["NgayVL"] ?? '';

        if (!empty($HoTen)) {
            $sql = "INSERT INTO nhanvien (HoTen, GioiTinh, NgaySinh, NgayVL)
                    VALUES ('$HoTen', '$GioiTinh', '$NgaySinh', '$NgayVL')";
            echo $conn->query($sql) ? json_encode(["message" => "Thêm nhân viên thành công"]) 
                                    : json_encode(["error" => "Không thể thêm nhân viên"]);
        } else {
            echo json_encode(["error" => "Thiếu dữ liệu bắt buộc"]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $MaNV = $data["MaNV"] ?? '';
        $HoTen = $data["HoTen"] ?? '';
        $GioiTinh = $data["GioiTinh"] ?? '';
        $NgaySinh = $data["NgaySinh"] ?? '';
        $NgayVL = $data["NgayVL"] ?? '';

        if (!empty($MaNV)) {
            $sql = "UPDATE nhanvien SET 
                        HoTen='$HoTen', GioiTinh='$GioiTinh', NgaySinh='$NgaySinh', NgayVL='$NgayVL'
                    WHERE MaNV='$MaNV'";
            echo $conn->query($sql) ? json_encode(["message" => "Cập nhật thành công"])
                                    : json_encode(["error" => "Không thể cập nhật"]);
        } else {
            echo json_encode(["error" => "Thiếu mã nhân viên"]);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $MaNV = $data["MaNV"] ?? '';

        if (!empty($MaNV)) {
            $sql = "DELETE FROM nhanvien WHERE MaNV='$MaNV'";
            echo $conn->query($sql) ? json_encode(["message" => "Xóa thành công"])
                                    : json_encode(["error" => "Không thể xóa"]);
        } else {
            echo json_encode(["error" => "Thiếu mã nhân viên"]);
        }
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
        break;
}

$conn->close();
?>
