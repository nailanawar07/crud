<?php
include_once("koneksi.php");

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Mahasiswa.xls");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Excel</title>
</head>
<body>
    <h1>DATA MAHASISWA</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Nomor Telepon</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $result = mysqli_query($mysqli, "SELECT * FROM mahasiswa ORDER BY id ASC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['nama']."</td>";
                echo "<td>".$row['alamat']."</td>";
                echo "<td>".$row['telepon']."</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    
</body>
</html>