<?php
require_once '../database/dbcon.php';

$mahang = $_POST['mahang'];

$sql = "SELECT * FROM mathang WHERE mahang LIKE '%$mahang%'";
$result = mysqli_query($conn, $sql);

echo "<h2 style='text-align:center;'>KẾT QUẢ THỐNG KÊ THEO ĐỊA CHỈ: $mahang</h2>";
echo "<table border='1' width='80%' align='center' cellpadding='10'>";
echo "<tr>
        <th>Mã hàng</th>
        <th>Tên hàng</th>
        <th>Mã công ty</th>
        <th>Mã loại hàng</th>
        <th>Số lượng</th>
        <th>Đơn vị tính</th>
        <th>Giá hàng</th>
    </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['mahang']}</td>
            <td>{$row['tenhang']}</td>
            <td>{$row['macongty']}</td>
            <td>{$row['maloaihang']}</td>
            <td>{$row['soluong']}</td>
            <td>{$row['donvitinhchuoi']}</td>
            <td>{$row['gaihang']}</td>
          </tr>";
}

echo "</table>";
echo "<br><br>";
echo "<a href='MH_quanly.php' style='display: inline-block;  padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;'>Quay lại</a>";
mysqli_close($conn);
?>
