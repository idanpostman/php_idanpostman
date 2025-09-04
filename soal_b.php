<?php
// pengaturan database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    
define('DB_PASS', '');       
define('DB_NAME', 'dba1');    

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die('Koneksi Gagal: ' . $mysqli->connect_error);
}

$search_keyword = isset($_GET['search_hobi']) ? trim($_GET['search_hobi']) : '';

$sql = "
    SELECT
        hobi,
        COUNT(DISTINCT person_id) AS jumlah_person
    FROM
        hobi
";

if (!empty($search_keyword)) {
    $sql .= " WHERE hobi LIKE ?";
}

$sql .= "
    GROUP BY
        hobi
    ORDER BY
        jumlah_person DESC
";

$stmt = $mysqli->prepare($sql);

if (!empty($search_keyword)) {
    $search_param = "%" . $search_keyword . "%";
    $stmt->bind_param("s", $search_param);
}

$stmt->execute();

$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 2 - A</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        h1, h2 {
            text-align: center;
        }
        .search-container {
            margin-bottom: 20px;
            text-align: center;
        }
        input[type="text"] {
            padding: 8px;
            width: 300px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            
        }
        th {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
        }
         td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>Laporan Jumlah Orang per Hobi</h1>

    <div class="search-container">
        <form action="" method="GET">
            <input type="text" name="search_hobi" placeholder="Ketik hobi yang dicari..." value="<?php echo htmlspecialchars($search_keyword); ?>">
            <input type="submit" value="Cari">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Hobi</th>
                <th>Jumlah Person</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['hobi']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jumlah_person']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo '<tr><td colspan="2" style="text-align:center;">Data tidak ditemukan.</td></tr>';
            }
            ?>
        </tbody>
    </table>

</body>
</html>
<?php

$stmt->close();
$mysqli->close();
?>