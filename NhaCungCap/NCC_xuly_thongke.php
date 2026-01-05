<?php
require_once '../database/dbcon.php';

$diachi = $_POST['diachi'];

$sql = "SELECT * FROM nhacungcap WHERE diachi LIKE '%$diachi%'";
$result = mysqli_query($conn, $sql);

echo "<h2 style='text-align:center;'>KẾT QUẢ THỐNG KÊ THEO ĐỊA CHỈ: $diachi</h2>";
echo "<table border='1' width='80%' align='center' cellpadding='10'>";
echo "<tr>
        <th>Mã công ty</th>
        <th>Tên công ty</th>
        <th>Tên giao dịch</th>
        <th>Địa chỉ</th>
        <th>Điện thoại</th>
        <th>Fax</th>
        <th>Email</th>
    </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['macongty']}</td>
            <td>{$row['tencongty']}</td>
            <td>{$row['tengiaodich']}</td>
            <td>{$row['diachi']}</td>
            <td>{$row['dienthoai']}</td>
            <td>{$row['fax']}</td>
            <td>{$row['email']}</td>
          </tr>";
}

echo "</table>";
echo "<br><br>";
echo "<a href='NCC_quangly.php' style='display: inline-block;  padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;'>Quay lại</a>";
mysqli_close($conn);
?>
