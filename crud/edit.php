
<!-- pemanggilan data berdasarkan id yang di kirim  -->
<?php
include ("koneksi.php");
$id = $_GET['id'];
$sql = mysqli_query($con,"SELECT * from tamu where id='$id'");
$data = mysqli_fetch_array($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
</head>
<body>
    <h1>Edit Buku Tamu</h1>
    <a href="list.php">Lihat List buku Tamu</a>

<form action="edit_proses.php" method="POST">

    <table width="50%">
        <tr>
            <td>
                <label >Nama</label>
            </td>
            <td>

            <!-- tambahkan input id utk mengirim id ke edit_proses.php -->
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <!-- value berfungsi untuk memanggil data dari database -->
                <input type="text" name="nama" value="<?= $data['nama'] ?>" placeholder="Masukan Nama">
            </td>
        </tr>
        <tr>
            <td>
                <label>Email</label>
            </td>
            <td>
                <input type="email" name="email" value= "<?=$data ['email']?>" placeholder="Masukan Email">
            </td>
        </tr>
        <tr>
            <td>
                <label > Komentar</label>
            </td>
            <td>
                <textarea name="komentar" rows="4" ><?= $data['komentar'] ?></textarea>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="simpan" value="Update">
            </td>
        </tr>
    </table>
    
</form>
    
</body>
</html>