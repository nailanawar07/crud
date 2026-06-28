<?php 
include_once("koneksi.php");
    if(isset ($_POST ['edit'])) {
        $id = $_POST ['id'];
        $nama = $_POST ['nama'];
        $email = $_POST ['email'];
        $pass = $_POST ['pass'];
        $result = mysqli_query($mysqli, "UPDATE isi SET nama='$nama', email='$email', pass='$pass' WHERE id=$id");
        header("Location: index.php");
    }
    $id = $_GET['id'];
    $result = mysqli_query($mysqli, "SELECT * FROM isi WHERE id=$id");
    while ($isi = mysqli_fetch_array($result)) {
        $nama = $isi ['nama'];
        $email = $isi ['email'];
        $pass = $isi ['pass'];
    }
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
    <div class="kotak">
    <a href="index.php">back</a>
    <br><br>
    <form action="edit.php" method="POST">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $nama ?>"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" value="<?php echo $email ?>"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="pass" value="<?php echo $pass ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                    <input type="submit" name="edit" value="update">
                </td>
            </tr>
        </table>
    </form>

    </div>
</body>
</html>