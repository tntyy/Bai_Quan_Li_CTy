<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thống kê</title>
    <link rel="stylesheet" type="text/css" href="../CSS/style1.css">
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
        </style>
    <style>
        form {
            position: relative;
            left: 520px;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">NHẬP THÔNG TIN THỐNG KÊ</h2>

    <form action="MH_xuly_thongke.php" method="post">
        <pre>   
    Mã hàng: <input type="text" name="mahang" required>

        <input class="them" type="submit" value="Thống kê">

    <a style=" left: 600px; font-size: 20px; text-decoration: none;" href="MH_quanly.php">← Quay lại danh sách</a>

        </pre>
    </form>

</body>
</html>
