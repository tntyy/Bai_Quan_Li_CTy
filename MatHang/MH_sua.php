<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<link rel="stylesheet" type="text/css" href="../css/style1.css">
<title>Sửa mặt hàng</title>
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
</head>
<body>
    <form action="MH_xuly_sua.php" method="post" enctype="multipart/form-data">
    <?php
    require_once '../database/dbcon.php';
    $mahang = mysqli_real_escape_string($conn, $_GET["mahang"]);
    $sql = "SELECT * FROM mathang WHERE mahang = '$mahang'";

    $result = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_array($result)){
    ?>
    <pre>
        <h1>THAY ĐỔI THÔNG TIN MẶT HÀNG</h1>
    Mã hàng      <input type="text" name="mahang" value="<?php echo $row["mahang"]?>" 
    readonly>   
    Tên hàng     <input type="text" name="tenhang" value="<?php echo $row["tenhang"]?>">

    Mã công ty   <select name="macongty" required>
                    <?php
                        $macongty = $row["macongty"];
                        $result_ncc = mysqli_query($conn, "SELECT macongty FROM nhacungcap");
                        while ($ncc = mysqli_fetch_assoc($result_ncc)) {
                            $selected = ($ncc['macongty'] == $macongty) ? 'selected' : '';
                            echo "<option value='{$ncc['macongty']}' $selected> ({$ncc['macongty']})</option>";
                        }
                    ?>
                </select>

    Mã loại hàng <input type="text" name="maloaihang" value="<?php echo $row["maloaihang"]?>">

    Số lượng     <input type="number" name="soluong" value="<?php echo $row["soluong"]?>">

    Đơn vị tính  <input type="text" name="donvitinhchuoi" value="<?php echo $row["donvitinhchuoi"]?>">

    Giá hàng     <input type="number" name="gaihang" value="<?php echo $row["gaihang"]?>">
    
                <input class="them" type="submit" value="Lưu thay đổi">

            <a href="MH_quanly.php">← Quay lại danh sách</a>
    </pre>
    <?php
    }
    mysqli_close($conn);
    ?>
    </form>
</body>
</html>