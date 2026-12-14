<?php
include ("koneksi.php");
$nim = $_GET['nim'];
$sql = mysqli_query($con,"SELECT * FROM mahasiswa where nim ='$nim'");
$data = mysqli_fetch_assoc($sql);
?>

<div class="container">

<form action ="" method="POST">
<div class="mb-3">
  <label  class="form-label">NIM</label>
  <input type="text" class="form-control" readonly name="nim" value="<?=$data['nim']?>" >
</div>
<div class="mb-3">
  <label  class="form-label">Nama Mahasiswa</label>
    <input type="text" class="form-control" name="nama_mhs" value="<?=$data['nama_mhs']?>" >
</div>
<div class="mb-3">
  <label  class="form-label">Tanggal Lahir</label>
    <input type="date" class="form-control" name="tgl_lahir" value="<?=$data['tgl_lahir']?>">
</div>
<div class="mb-3">
  <label  class="form-label">Alamat</label>
    <textarea class="form-control" rows="4" name = "alamat"><?=$data['alamat']?></textarea>
</div>
<div class="mb-3">
    <input type="submit" value="Simpan" name="submit" class="btn btn-primary">
    <a href="index.php?page=mahasiswa" class="btn btn-secondary">Batal</a>
</div>
</form>
</div>

<?php


if(isset($_POST['submit'])){
    $nim = $_POST['nim'];
    $nama_mhs = $_POST['nama_mhs'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];

    $sql = mysqli_query($con, "UPDATE mahasiswa 
    SET 
    nama_mhs = '$nama_mhs',
    tgl_lahir = '$tgl_lahir',
    alamat = '$alamat' 
    WHERE nim = '$nim'
    ");
    if($sql){
        header('Location:index.php?page=mahasiswa');
    }
}


?>