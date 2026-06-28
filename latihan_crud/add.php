<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">back</a><br><br>
    <form action="add.php" method="post">
    <table>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama"></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="email" name="email"></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="pass"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="add" value="tambah"></td>
        </tr>
    </table>
    </form>
    <?php 
    if(isset($_POST['add'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        include_once("koneksi.php");
        $result = mysqli_query($mysqli, "INSERT INTO isi(nama, email, pass) VALUES('$nama', '$email', '$pass')");
        echo "data ditambahkan <a href='index.php'>lihat.</a>";
    }
?>
  
   
</body>
</html>