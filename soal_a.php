<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 1 - A</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: inline-block;
            width: 180px;
            margin-right: 10px;
        }
        input[type="number"], input[type="text"] {
            padding: 5px;
            border: 1px solid #111;
            border-radius: 4px;
        }
        input[type="submit"] {
            padding: 8px 15px;
            background-color: #ffff;
            color: black;
            border: 1px solid #111;
            border-radius: 4px;
            cursor: pointer;
        }

        .result-box {
            border: 1px solid #000;
            padding: 20px;
            margin-top: 20px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <?php
    if (isset($_POST['data']) && is_array($_POST['data'])) {
    ?>
        
        <div class="result-box">
            <?php
            $input_data = $_POST['data'];

            foreach ($input_data as $row_num => $columns) {
                foreach ($columns as $col_num => $value) {

                    echo "<b>" . htmlspecialchars($row_num) . "." . htmlspecialchars($col_num) . " : </b>" . htmlspecialchars($value) . "<br>";
                }
            }
            ?>
        </div>

    <?php

    } elseif (isset($_POST['jumlah_baris']) && isset($_POST['jumlah_kolom'])) {
        $rows = (int)$_POST['jumlah_baris'];
        $cols = (int)$_POST['jumlah_kolom'];
    ?>
        
        <form action="" method="post">
            <?php
            for ($i = 1; $i <= $rows; $i++) {
                for ($j = 1; $j <= $cols; $j++) {
            ?>
                    <div class="form-group">
                        <label for="input_<?php echo $i . '_' . $j; ?>"><?php echo $i . "." . $j; ?>:</label>
                        <input type="text" id="input_<?php echo $i . '_' . $j; ?>" name="data[<?php echo $i; ?>][<?php echo $j; ?>]" required>
                    </div>
            <?php
                }
            }
            ?>
            <input type="submit" value="SUBMIT">
        </form>

    <?php
    } else {
    ?>
        
        <form action="" method="post">
            <div class="form-group">
                <label for="jumlah_baris">Inputkan Jumlah Baris:</label>
                <input type="number" id="jumlah_baris" name="jumlah_baris" value="1" min="1" required>
                <span>Contoh: 1</span>
            </div>
            <div class="form-group">
                <label for="jumlah_kolom">Inputkan Jumlah Kolom:</label>
                <input type="number" id="jumlah_kolom" name="jumlah_kolom" value="3" min="1" required>
                <span>Contoh: 3</span>
            </div>
            <input type="submit" value="SUBMIT">
        </form>

    <?php
    }
    ?>

</body>
</html>