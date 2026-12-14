<?php
include("koneksi.php");
$nim = $_GET['nim'];
$sql = mysqli_query($con,"DELETE FROM mahasiswa WHERE nim = '$nim'");

if ($sql){
    header("Location:index.php?page=mahasiswa");
}
?>