<?php
include_once("koneksi.php");
$result = mysqli_query($mysqli, "SELECT * FROM mahasiswa ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Homepage</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="bg-image"></div>
        <div class="bg-text">
            <button class="buttonTambah">
                <a href="add.php"> Tambah </a> 
            </button>
            <button class="buttonExport">
                <a href="export.php"> Export </a>
            </button>
            <br/><br/>
            <center>
                <table class="index">
                    <tr>
                        <th>ID</th>
                        <th>NAMA</th>
                        <th>ALAMAT</th>
                        <th>TELEPON</th>
                        <th>AKSI</th>
                    </tr>
                    
<?php
while($mahasiswa = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td>".$mahasiswa['id']."</td>";
    echo "<td>".$mahasiswa['nama']."</td>";
    echo "<td>".$mahasiswa['alamat']."</td>";
    echo "<td>".$mahasiswa['telepon']."</td>";
    echo "<td style='padding: 0 0 0 5px;'>
              <a href='edit.php?id=$mahasiswa[id]' class='buttonEditDelete'>
                  <i class='fas fa-pencil-alt'></i>
              </a> | 
              <a href='delete.php?id=$mahasiswa[id]' class='buttonEditDelete'>
              <i class='fas fa-trash-alt'></i>
              </a>
          </td>";
    echo "</tr>";
}
?>
                </table>
            </center>
        </div>
    </body>
</html>
