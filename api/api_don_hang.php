<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json; charset=UTF-8");
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT dh.SoDH, dh.NgayTao, dh.GiamGia, nv.HoTen AS TenNhanVien
                FROM donhang dh
                LEFT JOIN nhanvien nv ON dh.MaNV = nv.MaNV";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        echo json_encode($rows, JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $NgayTao = $data["NgayTao"] ?? date("Y-m-d");
        $GiamGia = $data["GiamGia"] ?? 0;
        $MaNV = $data["MaNV"] ?? '';

        $sql = "INSERT INTO donhang (NgayTao, GiamGia, MaNV)
                VALUES ('$NgayTao', '$GiamGia', '$MaNV')";
        echo $conn->query($sql) ? json_encode(["message" => "Thêm đơn hàng thành công"]) 
                                : json_encode(["error" => "Không thể thêm đơn hàng"]);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $SoDH = $data["SoDH"] ?? '';
        $NgayTao = $data["NgayTao"] ?? '';
        $GiamGia = $data["GiamGia"] ?? 0;
        $MaNV = $data["MaNV"] ?? '';

        if (!empty($SoDH)) {
            $sql = "UPDATE donhang SET NgayTao='$NgayTao', GiamGia='$GiamGia', MaNV='$MaNV'
                    WHERE SoDH='$SoDH'";
            echo $conn->query($sql) ? json_encode(["message" => "Cập nhật thành công"])
                                    : json_encode(["error" => "Không thể cập nhật"]);
        } else {
            echo json_encode(["error" => "Thiếu số đơn hàng"]);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $SoDH = $data["SoDH"] ?? '';

        if (!empty($SoDH)) {
            $sql = "DELETE FROM donhang WHERE SoDH='$SoDH'";
            echo $conn->query($sql) ? json_encode(["message" => "Xóa thành công"])
                                    : json_encode(["error" => "Không thể xóa"]);
        } else {
            echo json_encode(["error" => "Thiếu số đơn hàng"]);
        }
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
        break;
}

$conn->close();
?>
