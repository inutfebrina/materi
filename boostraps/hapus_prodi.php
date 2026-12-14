<?php
include ("koneksi.php");
$id = $_GET ['id'];

$sql = mysqli_query ($con, "DELETE FROM prodi WHERE prodi_id = $id");
if ($sql){
    header("Location:index.php?page=prodi");
}
?>