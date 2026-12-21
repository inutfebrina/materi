<h1>Data Mahasiswa</h1>
<a href="index.php?page=tambah_mahasiswa" class="btn btn-primary mb-3">Tambah Data</a>
<div class="border rounded-3 overflow-auto bg-body">
<table class="table mb-0 table-striped" >
        <th >No</th>
        <th >NIM</th>
        <th >Nama</th>
        <th> Prodi</th>
        <th >Tanggal Lahir</th>
        <th >Alamat</th>
        <th >Action</th>
    </tr>
    <?php
    include ("koneksi.php");
    $no = 0;
    // query join table
    $sql = mysqli_query ($con, "SELECT * FROM mahasiswa 
    LEFT JOIN prodi ON mahasiswa.prodi_id = prodi.prodi_id");
    while($data= mysqli_fetch_array($sql)){
        $no++
        ?>
        <tr>
            <td><?=$no?></td>
            <td><?=$data['nim']?></td>
            <td><?=$data['nama_mhs']?></td>
            <td><?=$data['prodi_nama']?></td>
            <td><?=$data['tgl_lahir']?></td>
            <td><?=$data['alamat']?></td>
            <td>
            <a href="index.php?page=edit_mahasiswa&nim=<?=$data['nim']?>"><i class="fa fa-pencil text-success"></i></a>
                <a onclick="return confirm('Yakin akan dihapus?')" href="index.php?page=hapus_mahasiswa&nim=<?=$data['nim']?>"><i class="fa fa-trash text-danger"></i></a>
            </td>

        </tr>
        <?php
    }
    ?>

</table>
</div>