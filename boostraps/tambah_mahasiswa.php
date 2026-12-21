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

<!-- prodi -->
<div class="mb-3">
  <label class="form-label"> Prodi </label>
  <select class ="form-select" name ="prodi_id">
    <option>-- Pilih Prodi --</option>
    <?php
    include ("koneksi.php");

    $sql_prodi = mysqli_query ($con, "SELECT * FROM prodi");
    while($prodi = mysqli_fetch_array($sql_prodi)){
    ?>
    <option value="<?=$prodi['prodi_id']?>">
      <?=$prodi['prodi_nama'] . " - " .$prodi['prodi_kode']?>
    </option>
    <?php
    }
    ?>
</select>
</div>
<!-- end prodi -->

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


if(isset($_POST['submit'])){
    $nim = $_POST['nim'];
    $nama_mhs = $_POST['nama_mhs'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['prodi_id'];

    $sql = mysqli_query($con,"INSERT INTO mahasiswa(nim,nama_mhs,prodi_id,tgl_lahir,alamat)
    VALUES ('$nim','$nama_mhs','$prodi','$tgl_lahir','$alamat')");
    if($sql){
        header('Location:index.php?page=mahasiswa');
    }
}


?>