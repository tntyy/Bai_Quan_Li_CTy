<?php
require_once '../database/dbcon.php';
$mahang = $_POST['mahang'];
$tenhang = $_POST['tenhang'];
$macongty = $_POST['macongty'];
$maloaihang = $_POST['maloaihang'];
$soluong = $_POST['soluong'];
$donvitinhchuoi = $_POST['donvitinhchuoi'];
$giatien = $_POST['giatien'];

$sql = "INSERT INTO mathang (mahang, tenhang, macongty, maloaihang, soluong, donvitinhchuoi, gaihang) 
        VALUES ('$mahang', '$tenhang', '$macongty', '$maloaihang', '$soluong', '$donvitinhchuoi', '$giatien')";
if (mysqli_query($conn, $sql)) {
    header("location: MH_quanly.php");
    exit();
} else {
    echo "Lỗi khi thêm dữ liệu: " . mysqli_error($conn);
}

?>
