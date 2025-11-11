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
        $sql = "SELECT ctdh.SoDH, ctdh.MaSP, sp.TenSP, ctdh.SL, ctdh.Gia
                FROM chitietdonhang ctdh
                JOIN sanpham sp ON ctdh.MaSP = sp.MaSP";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        echo json_encode($rows, JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $SoDH = $data["SoDH"] ?? '';
        $MaSP = $data["MaSP"] ?? '';
        $SL = $data["SL"] ?? 0;
        $Gia = $data["Gia"] ?? 0;

        if (!empty($SoDH) && !empty($MaSP)) {
            $sql = "INSERT INTO chitietdonhang (SoDH, MaSP, SL, Gia)
                    VALUES ('$SoDH', '$MaSP', '$SL', '$Gia')";
            echo $conn->query($sql) ? json_encode(["message" => "Thêm chi tiết đơn hàng thành công"]) 
                                    : json_encode(["error" => "Không thể thêm chi tiết đơn hàng"]);
        } else {
            echo json_encode(["error" => "Thiếu mã sản phẩm hoặc số đơn hàng"]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $SoDH = $data["SoDH"] ?? '';
        $MaSP = $data["MaSP"] ?? '';
        $SL = $data["SL"] ?? 0;
        $Gia = $data["Gia"] ?? 0;

        if (!empty($SoDH) && !empty($MaSP)) {
            $sql = "UPDATE chitietdonhang 
                    SET SL='$SL', Gia='$Gia'
                    WHERE SoDH='$SoDH' AND MaSP='$MaSP'";
            echo $conn->query($sql) ? json_encode(["message" => "Cập nhật thành công"])
                                    : json_encode(["error" => "Không thể cập nhật"]);
        } else {
            echo json_encode(["error" => "Thiếu mã sản phẩm hoặc số đơn hàng"]);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $SoDH = $data["SoDH"] ?? '';
        $MaSP = $data["MaSP"] ?? '';

        if (!empty($SoDH) && !empty($MaSP)) {
            $sql = "DELETE FROM chitietdonhang WHERE SoDH='$SoDH' AND MaSP='$MaSP'";
            echo $conn->query($sql) ? json_encode(["message" => "Xóa thành công"])
                                    : json_encode(["error" => "Không thể xóa"]);
        } else {
            echo json_encode(["error" => "Thiếu mã sản phẩm hoặc số đơn hàng"]);
        }
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
        break;
}

$conn->close();
?>
