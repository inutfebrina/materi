<?php
include ("koneksi.php");
$id = $_GET['id'];
$sql = mysqli_query($con,"SELECT * FROM prodi WHERE prodi_id = $id");
$data= mysqli_fetch_assoc($sql);
?>
<h1>Edit Data Prodi</h1>
<form method="POST" action="">
    <label class="form-label">Kode Prodi</label>
    <input type="text" name="kode_prodi" class="form-control" value="<?=$data['prodi_kode']?>"> 
    <label class="form-label">Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control" value ="<?=$data['prodi_nama']?>">
    <input type="submit" name="edit" class="btn btn-primary mt-4" value="Simpan">
    <a class="btn btn-secondary mt-4" href="index.php?page=prodi"> Batal</a>
</form>
<?php
if(isset($_POST['edit'])){
    
    $kode_prodi = $_POST['kode_prodi'];
    $nama_prodi = $_POST['nama_prodi'];

    $update = mysqli_query($con,"UPDATE prodi SET
    prodi_kode = '$kode_prodi',
    prodi_nama = '$nama_prodi'
    WHERE prodi_id = $id");
    // var_dump($sql);
    if($update){
        header ("Location:index.php?page=prodi");
    }

    
    }
    ?>