<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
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
            margin-top: 20px;
        }
        </style>
</head>
<body>
<h2>QUẢN LÝ NHÀ CUNG CẤP</h2>
<table width="100%" align=center>
<tr>
    <th>Mã công ty</th>
    <th>Tên công ty</th>
    <th>Tên giao dịch</th>
    <th>Địa chỉchỉ</th>
    <th>Điện thoạithoại</th>
    <th>FaxFax</th>
    <th>Email</th>
    <th>Sửa</th>
    <th>Xóa</th>    
</tr>
<?php
require_once '../database/dbcon.php';
$sql = "select * from nhacungcap";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_array($result)) {
?>
    <tr>
        <td><?php echo $row['macongty']?></td>
        <td><?php echo $row['tencongty']?></td>
        <td><?php echo $row['tengiaodich']?></td>
        <td><?php echo $row['diachi']?></td>
        <td><?php echo $row['dienthoai']?></td>
        <td><?php echo $row['fax']?></td>
        <td><?php echo $row['email']?></td>
        <td><a href="NCC_sua.php?macongty=<?php echo $row['macongty']?>">Sửa</a></td>
        <td><a href="NCC_xoa.php?macongty=<?php echo $row['macongty']?>">Xóa</a></td>
    </tr>
<?php
}
mysqli_close($conn);
?>
</table>
</br>
    <a href="NCC_thongke.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Thống kê</a>
    <a href="NCC_them.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Thêm</a>
    <a href="../Users/index.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Quay về trang chính</a>

</body>
</html>