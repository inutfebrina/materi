<?php

include ("koneksi.php");

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$komentar = $_POST['komentar'];

$sql = mysqli_query ($con , "UPDATE tamu SET nama = '$nama', email = '$email' ,komentar = '$komentar' 
                    WHERE id = $id");

if($sql){
    echo "Data Berhasil di Update";
    echo "<br><a href=list.php> Lihat Data Buku Tamu </a>";
}
?>