<?php 
header('Content-Type: text/html; charset=utf-8'); 
require_once '../database/dbcon.php';

$tencongty = $_POST["tencongty"];
$tengiaodich = $_POST["tengiaodich"];
$diachi = $_POST["diachi"];
$dienthoai = $_POST["dienthoai"];
$fax = $_POST["fax"];
$email = $_POST["email"];
$macongty = $_POST["macongty"];

// Sử dụng truy vấn an toàn hơn
$sql = "UPDATE nhacungcap 
        SET tencongty = '$tencongty', 
            tengiaodich = '$tengiaodich', 
            diachi = '$diachi', 
            dienthoai = '$dienthoai', 
            fax = '$fax', 
            email = '$email' 
        WHERE macongty = '$macongty'";

mysqli_query($conn, $sql);
mysqli_close($conn);

// Quay về trang quản lý
header("location: NCC_quangly.php");
?>
