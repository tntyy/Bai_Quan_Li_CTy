<?php
require_once '../database/dbcon.php';
$macongty = $_POST["macongty"];
$tencongty = $_POST["tencongty"];
$tengiaodich = $_POST["tengiaodich"];
$diachi = $_POST["diachi"];
$dienthoai = $_POST["dienthoai"];
$fax = $_POST["fax"];
$email = $_POST["email"];


$sql = "insert into nhacungcap(macongty, tencongty, tengiaodich, diachi, dienthoai, fax, email)
values('$macongty', '$tencongty', '$tengiaodich', '$diachi', '$dienthoai', '$fax', '$email')";

mysqli_query($conn, $sql);
mysqli_close($conn);
header("location: NCC_quangly.php");
?>