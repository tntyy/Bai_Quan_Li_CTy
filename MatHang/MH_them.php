<?php
require_once '../database/dbcon.php';
header('Content-Type: text/html; charset=utf-8');
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm mặt hàng</title>
    <link rel="stylesheet" type="text/css" href="../css/style1.css">
    <style>
        form{
            position: relative;
            left: 520px;
            font-size: 20px;
        }
        a{
            position: relative;
            left: 600px;
            font-size: 20px;
            text-decoration: none;
        }
        .them{
            padding: 10px 20px; 
            font-size: 16px;
            background-color: #f44336;
            color: white;   
            border: none;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        </style>
</head>
<body>
    <h2>THÊM MẶT HÀNG MỚI</h2>
    <form  action="MH_xuly_them.php" method="post">
        <pre>
Mã hàng        <input type="text" name="mahang" required>

Tên hàng       <input type="text" name="tenhang" required>

Mã công ty     <select name="macongty" required>
<?php
    $result = mysqli_query($conn, "SELECT macongty FROM nhacungcap");
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['macongty']}'> ({$row['macongty']})</option>";
        }
    } else {
        echo "<option disabled>Không có nhà cung cấp</option>";
    }
?>
</select>

Mã loại hàng   <input type="text" name="maloaihang" required>

Số lượng       <input type="number" name="soluong" required>

Đơn vị tính    <input type="text" name="donvitinhchuoi" required>

Giá hàng       <input type="number" name="giatien" required>

               <input type="submit" class="them" value="Thêm"> 
        </pre>
    </form>
    <br>    
    <a href="MH_quanly.php">← Quay lại danh sách</a>
</body>
</html>
