<?php header('Content-Type: text/html; charset=utf-8'); ?>
<html>
    <header>
    <title>Thêm nhà cung cấp</title>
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
        </style>

        </header>

<body>
<form action="NCC_xuly_them.php" method="post" enctype="multipart/form-data">
<pre>
<h1>THÊM NHÀ CUNG CẤP MỚI</h1>

Mã công ty       <input type="text" name="macongty" required>

Tên công ty      <input type="text" name="tencongty" required>

Tên giao dịch    <input type="text" name="tengiaodich" required>

Địa chỉ          <input type="text" name="diachi" required>

Điện thoại       <input type="text" name="dienthoai" required>

Fax              <input type="text" name="fax" required>

Email            <input type="email" name="email" required>

            <input class="them" type="submit" value="Thêm">

<a style="  left: 600px; font-size: 20px; text-decoration: none;" href="NCC_quangly.php">← Quay lại danh sách</a>

</pre>
</form>
</body>
</html>