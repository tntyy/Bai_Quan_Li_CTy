<select name="maloai">
            <?php
            require_once '../database/dbcon.php';
            $sql_select = "select * from nhacungcap";
            $result_select = mysqli_query($conn, $sql_select);
            while ($row_select = mysqli_fetch_array($result_select)){
            ?>
                    <option value="<?php echo $row_select['macongty']?>">
                    <?php echo $row_select['tencoongty']?>
                    </option>
            <?php
            }
            ?>
</select>