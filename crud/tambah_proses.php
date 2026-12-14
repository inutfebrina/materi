<?php
// memanggil file koneksi
include ("koneksi.php");

if(isset($_POST['simpan'])){
$nama= $_POST['nama'];
$email = $_POST['email'];
$komentar = $_POST['komentar'];
// sql query simpan data
$sql = mysqli_query($con,"INSERT into tamu(nama,email,komentar) 
VALUES ('$nama', '$email','$komentar') ");

if($sql){
    echo "Data berhasil Disimpan";
    // hyperlink ke halaman tambah.php
    echo "<br><a href =tambah.php>Kembali ke form Tambah Data</a>";
    echo "<br><a href =list.php>Lihat List Buku Tamu</a>";
}else{
    echo "Data Gagal Disimpan";
}
}


?>