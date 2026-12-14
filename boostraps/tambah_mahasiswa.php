<div class="container">

<form action ="" method="POST">
<div class="mb-3">
  <label  class="form-label">NIM</label>
  <input type="text" class="form-control" name="nim" >
</div>
<div class="mb-3">
  <label  class="form-label">Nama Mahasiswa</label>
    <input type="text" class="form-control" name="nama_mhs">
</div>
<div class="mb-3">
  <label  class="form-label">Tanggal Lahir</label>
    <input type="date" class="form-control" name="tgl_lahir">
</div>
<div class="mb-3">
  <label  class="form-label">Alamat</label>
    <textarea class="form-control" rows="4" name = "alamat"></textarea>
</div>
<div class="mb-3">
    <input type="submit" value="Simpan" name="submit" class="btn btn-primary">
    <a href="index.php?page=mahasiswa" class="btn btn-secondary">Batal</a>
</div>
</form>
</div>

<?php
include ("koneksi.php");

if(isset($_POST['submit'])){
    $nim = $_POST['nim'];
    $nama_mhs = $_POST['nama_mhs'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];

    $sql = mysqli_query($con,"INSERT INTO mahasiswa(nim,nama_mhs,tgl_lahir,alamat)
    VALUES ('$nim','$nama_mhs','$tgl_lahir','$alamat')");
    if($sql){
        header('Location:index.php?page=mahasiswa');
    }
}


?>