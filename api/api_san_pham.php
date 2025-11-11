<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT sp.MaSP, sp.TenSP, sp.GiaBan, sp.CachDung, dm.TenDM, dvt.TenDVT
                FROM sanpham sp
                JOIN danhmuc dm ON sp.MaDM = dm.MaDM
                JOIN donvitinh dvt ON sp.MaDVT = dvt.MaDVT";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $TenSP = $data["TenSP"] ?? '';
        $GiaBan = $data["GiaBan"] ?? 0;
        $CachDung = $data["CachDung"] ?? '';
        $MaDM = $data["MaDM"] ?? '';
        $MaDVT = $data["MaDVT"] ?? '';

        if (!empty($TenSP) && !empty($MaDM) && !empty($MaDVT)) {
            $sql = "INSERT INTO sanpham (TenSP, GiaBan, CachDung, MaDM, MaDVT)
                    VALUES ('$TenSP', '$GiaBan', '$CachDung', '$MaDM', '$MaDVT')";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Thêm sản phẩm thành công"]);
            } else {
                echo json_encode(["error" => "Không thể thêm sản phẩm"]);
            }
        } else {
            echo json_encode(["error" => "Thiếu dữ liệu bắt buộc"]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $MaSP = $data["MaSP"] ?? '';
        $TenSP = $data["TenSP"] ?? '';
        $GiaBan = $data["GiaBan"] ?? 0;
        $CachDung = $data["CachDung"] ?? '';
        $MaDM = $data["MaDM"] ?? '';
        $MaDVT = $data["MaDVT"] ?? '';

        if (!empty($MaSP)) {
            $sql = "UPDATE sanpham 
                    SET TenSP='$TenSP', GiaBan='$GiaBan', CachDung='$CachDung', MaDM='$MaDM', MaDVT='$MaDVT'
                    WHERE MaSP='$MaSP'";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Cập nhật thành công"]);
            } else {
                echo json_encode(["error" => "Không thể cập nhật"]);
            }
        } else {
            echo json_encode(["error" => "Thiếu mã sản phẩm"]);
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $MaSP = $data["MaSP"] ?? '';

        if (!empty($MaSP)) {
            $sql = "DELETE FROM sanpham WHERE MaSP='$MaSP'";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Xóa thành công"]);
            } else {
                echo json_encode(["error" => "Không thể xóa"]);
            }
        } else {
            echo json_encode(["error" => "Thiếu mã sản phẩm"]);
        }
        break;

    default:
        echo json_encode(["error" => "Phương thức không hợp lệ"]);
        break;
}

$conn->close();
?>
