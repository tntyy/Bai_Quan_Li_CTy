<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- <link rel="stylesheet" type="text/css" href="../CSS/style1.css"> -->
     <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            padding: 40px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007BFF;
            color: white;
            font-size: 1em;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }
        a{
            display: inline-block;
            padding: 10px 20px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        </style>
</head>
<body>
<h2>QUẢN LÝ MẶT HÀNG</h2>
<table width="100%" align=center>
<tr>
    <th>Mã hàng</th>
    <th>Tên hàng</th>
    <th>Mã công ty</th>
    <th>Mã loại hàng</th>
    <th>Số lượng</th>
    <th>Đơn vị tính</th>
    <th>Giá hàng</th>
    <th>Sửa</th>
    <th>Xóa</th>  
</tr>
<?php
require_once '../database/dbcon.php';
$sql = "select * from mathang";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_array($result)) {
?>
    <tr>
        <td><?php echo $row['mahang']?></td>
        <td><?php echo $row['tenhang']?></td>
        <td><?php echo $row['macongty']?></td>
        <td><?php echo $row['maloaihang']?></td>
        <td><?php echo $row['soluong']?></td>
        <td><?php echo $row['donvitinhchuoi']?></td>
        <td><?php echo $row['gaihang']?></td>
        <td><a href="MH_sua.php?mahang=<?php echo $row['mahang']?>">Sửa</a></td>
        <td><a href="MH_xoa.php?mahang=<?php echo $row['mahang']?>">Xóa</a></td>

    </tr>
<?php
}
mysqli_close($conn);
?>
</table>
</br>
    <a href="MH_thongke.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Thống kê</a>
    <a href="MH_them.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Thêm</a>
    <a href="../Users/index.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Quay về trang chính</a>

</body>
</html>