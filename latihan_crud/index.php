<?php
include_once("koneksi.php");

$result = mysqli_query($mysqli, "SELECT * FROM isi ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
    <a href="add.php">tambah</a> |
    <a href="export.php">export</a>
    <br><br>
    <table border="1">
        <tr>
            <td>ID</td>
            <td>Nama</td>
            <td>Email</td>
            <td>Password</td>
            <td>Aksi</td>
        </tr>
        <?php 
        while ($isi = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$isi['id']."</td>";
            echo "<td>".$isi['nama']."</td>";
            echo "<td>".$isi['email']."</td>";
            echo "<td>".$isi['pass']."</td>";
            echo "<td>
            <a href='edit.php?id=$isi[id]'>edit</a> | 
            <a href='delete.php?id=$isi[id]'>delete</a>
            </td>";
            echo"</tr>";
        }
        ?>
    </table>
    </center>
</body>
</html>