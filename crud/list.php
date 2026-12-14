<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Buku Tamu</title>
</head>
<body>
    <h1>List Buku Tamu</h1>
    <!-- hyperlink ke halaman tambah.php -->
<a href=tambah.php> Tambah Data </a>
<br><br>
    <table width="70%" border="1">
        <tr>
            <th>No </th>
            <th>Nama</th>
            <th>Email</th>
            <th>Komentar</th>
            <th>Date Create</th>
            <th>Action</th>
        </tr>
        <?php
            include ("koneksi.php");
            $no = 0;
            $sql = mysqli_query($con,"SELECT * from tamu");
            while($data =mysqli_fetch_array($sql) ){
                $no++;
        ?>
        <tr>
            <td> <?= $no ?></td>  
            <td> <?= $data['nama'] ?></td>
            <td> <?= $data['email'] ?></td>
            <td> <?= $data['komentar'] ?></td>  
            <td> <?= $data['date_create']?></td>
            <td align="center"> 
                <a href="edit.php?id=<?= $data['id'] ?>" style="color: blue;">Edit </a>
                || 
                <a href="hapus.php?id=<?= $data['id'] ?>" style="color: red;" 
                onclick="return confirm('Yakin Akan menghapus data ini')">Hapus</a>
                
</td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>