<?php
require_once '../database/dbcon.php';
$macongty = $_GET["macongty"];

// Xóa mặt hàng trước (các bản ghi liên quan)
$sql_mathang = "DELETE FROM mathang WHERE macongty = '$macongty'";
mysqli_query($conn, $sql_mathang);

// Sau đó xóa nhà cung cấp
$sql_ncc = "DELETE FROM nhacungcap WHERE macongty = '$macongty'";
mysqli_query($conn, $sql_ncc);

mysqli_close($conn);
header("Location: NCC_quangly.php");
exit();
?>
