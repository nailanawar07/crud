<!DOCTYPE html>
<html>
    <head>
        <title>Add Mahasiswa</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <center>
        <div class="kotak">
            <a href="index.php"><b> Go to Home </b></a>
            <br/><br/>
            
            <form action="add.php" method="POST" name="form1">
                <table align="center" class="tableAddEdit">
                    <tr>
                        <td>Nama</td>
                        <td><input type="text" name="nama" class="isi"></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>
                            <input type="text" name="alamat" class="isi">
                        </td>
                    </tr>
                    <tr>
                        <td>Telepon</td>
                        <td><input type="number" name="telepon" class="isi"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><input type="submit" name="submit" value="Tambah" class="buttonAdd"></td>
                    </tr>
                </table>
            </form>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    include_once("koneksi.php");
    $result = mysqli_query($mysqli, "INSERT INTO mahasiswa(nama, alamat, telepon) VALUES('$nama', '$alamat', '$telepon')");
    echo "User added successfully. <a href='index.php'>View mahasiswa</a>";
}
?>
        </div>
        </center>
    </body>
</html>