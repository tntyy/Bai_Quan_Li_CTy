<?php
require_once '../database/dbcon.php';

// Kiểm tra xem có tham số mahang được gửi không
if (isset($_GET['mahang'])) {
    $mahang = (int)$_GET['mahang']; // Ép kiểu int để chống SQL Injection

    // Xóa bản ghi trong bảng mathang
    $sql = "DELETE FROM mathang WHERE mahang = $mahang";
    if (mysqli_query($conn, $sql)) {
        // Thành công, chuyển hướng lại trang quản lý
        mysqli_close($conn);
        header("Location: MH_quanly.php");
        exit();
    } else {
        echo "Lỗi khi xóa mặt hàng: " . mysqli_error($conn);
    }
} else {
    echo "Không có mã hàng được chỉ định để xóa.";
}
?>
