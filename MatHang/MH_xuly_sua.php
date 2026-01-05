<?php 
require_once '../database/dbcon.php';
$mahang = $_POST['mahang'];
$tenhang = $_POST['tenhang'];
$macongty = $_POST['macongty'];
$maloaihang = $_POST['maloaihang'];
$soluong = $_POST['soluong'];
$donvitinhchuoi = $_POST['donvitinhchuoi'];
$giatien = $_POST['gaihang'];
$sql = "UPDATE mathang SET  
        tenhang='$tenhang', 
        macongty='$macongty', 
        maloaihang='$maloaihang',
         soluong='$soluong', 
         donvitinhchuoi='$donvitinhchuoi', 
         gaihang ='$giatien' WHERE mahang='$mahang'";
if (mysqli_query($conn, $sql)) {
    header("Location: MH_quanly.php");
    exit();
} else {
    echo "Lỗi cập nhật: " . mysqli_error($conn);
}

mysqli_close($conn);
?>