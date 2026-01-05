<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Sửa nhà cung cấp</title>
    <link rel="stylesheet" type="text/css" href="../css/style1.css">
    
        <style>
        .them {
            padding: 10px 20px; 
            font-size: 16px;
            background-color: #f44336;
            color: white;   
            border: none;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        form {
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
        </style>
        
</head>
<body>
<form action="NCC_xuly_sua.php" method="post">
<?php
require_once '../database/dbcon.php';
$macongty = $_GET["macongty"];
$sql = "SELECT * FROM nhacungcap WHERE macongty = '$macongty'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_array($result)) {
?>
<pre>
    <h1>THAY ĐỔI THÔNG TIN NHÀ CUNG CẤP</h1>
Mã công ty       <input type="text" name="macongty" value="<?php echo $row["macongty"]; ?>" readonly>

Tên công ty      <input type="text" name="tencongty" value="<?php echo $row["tencongty"]; ?>">

Tên giao dịch    <input type="text" name="tengiaodich" value="<?php echo $row["tengiaodich"]; ?>">

Địa chỉ          <input type="text" name="diachi" value="<?php echo $row["diachi"]; ?>">

Điện thoại       <input type="text" name="dienthoai" value="<?php echo $row["dienthoai"]; ?>">

Fax              <input type="text" name="fax" value="<?php echo $row["fax"]; ?>">

Email            <input type="email" name="email" value="<?php echo $row["email"]; ?>">

<input class="them" type="submit" value="Lưu thay đổi"> 

<a style="  left: 600px; font-size: 20px; text-decoration: none;" href="NCC_quangly.php">← Quay lại danh sách</a>
<?php
}
mysqli_close($conn);
?>
</form>
</body>
</html>
