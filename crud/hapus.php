<?php
include ("koneksi.php");

$id = $_GET['id'];

$sql = mysqli_query($con , "DELETE FROM tamu WHERE id = $id");

if($sql){
    //header berfungsi untuk mengarahkan file lansung
    header ("Location:list.php");

}
?>