<h1>Tambah Data Prodi</h1>
<form method="POST" action="">
    <label class="form-label">Kode Prodi</label>
    <input type="text" name="kode_prodi" class="form-control"> 
    <label class="form-label">Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control">
    <input type="submit" name="tambah" class="btn btn-primary mt-4" value="Simpan">
    <a class="btn btn-secondary mt-4" href="index.php?page=prodi"> Batal</a>
</form>
<?php
include ("koneksi.php");
if(isset($_POST['tambah'])){
    $kode_prodi = $_POST['kode_prodi'];
    $nama_prodi = $_POST['nama_prodi'];
    $sql = mysqli_query($con,"INSERT INTO prodi (prodi_kode,prodi_nama) 
    VALUES ('$kode_prodi','$nama_prodi')");
    if($sql){
        header ("Location:index.php?page=prodi");
    }}
    ?>