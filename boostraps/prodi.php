<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location:login.php");
}
?>
<h1>Data Prodi</h1>
<a class="btn btn-primary mb-3" href="index.php?page=tambah_prodi"><i class="fa fa-square-plus"></i> Tambah Data</a>

<div class="border rounded-3 overflow-auto bg-body">
<table class="table mb-0 table-striped" >
    <tr class="bg-primary">
        <th>NO </th>
        <th>Kode Prodi</th>
        <th>Nama Prodi</th>
        <th>Action</th>
    </tr>
<?php
include ("koneksi.php");
$no= 1;
$sql = mysqli_query($con, "SELECT * FROM prodi");
while($data=mysqli_fetch_array($sql)){
    ?>

    <tr>
    <td><?=$no++?></td>
    <td><?=$data['prodi_kode']?></td>
    <td><?=$data['prodi_nama']?></td>
    <td>
        <a href="index.php?page=edit_prodi&id=<?=$data['prodi_id']?>">
        <i class="fa fa-pencil text-success"></i></a>
        <a href="hapus_prodi.php?id=<?=$data['prodi_id']?>" onclick="return confirm('Yakin akan dihapus?')">
        <i class="fa fa-trash text-danger"></i></a>
</td>

    </tr>
    <?php
}
?>
</table>
</div>
