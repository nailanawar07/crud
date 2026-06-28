<?php
include_once("koneksi.php");
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($mysqli, "DELETE FROM mahasiswa WHERE id=$id");
    header("Location: index.php");
} 
else {
    echo "ID tidak ditemukan.";
}
?>