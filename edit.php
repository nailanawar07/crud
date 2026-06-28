<?php
include_once("koneksi.php");
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $result = mysqli_query($mysqli, "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', telepon='$telepon' WHERE id=$id");
    header("Location: index.php");
}
$id = $_GET['id'];
$result = mysqli_query($mysqli, "SELECT * FROM mahasiswa WHERE id=$id");
while ($mahasiswa = mysqli_fetch_array($result)) {
    $nama = $mahasiswa['nama'];
    $alamat = $mahasiswa['alamat'];
    $telepon = $mahasiswa['telepon'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<center>
        <div class="kotak">
            <a href="index.php"><b> Go to Home </b></a>
            <br/><br/>
            
            <form name="update_user" method="post" action="edit.php">
            <table width="90%" border="0" align="center" class="tableAddEdit">
                    <tr>
                        <td>Nama</td>
                        <td><input type="text" name="nama" value="<?php echo $nama; ?>" class="isi"></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>
                            <input type="text" name="alamat" value="<?php echo $alamat; ?>" class="isi">
                        </td>
                    </tr>
                    <tr>
                        <td>Telepon</td>
                        <td><input type="number" name="telepon" value="<?php echo $telepon; ?>" class="isi"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                            <input type="submit" name="update" value="Edit" class="buttonAdd">
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        </center>
</body>
</html>



