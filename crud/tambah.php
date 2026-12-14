<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
</head>
<body>
    <h1>Input Buku Tamu</h1>
    <a href="list.php">Lihat List buku Tamu</a>

<form action="tambah_proses.php" method="POST">

    <table width="50%">
        <tr>
            <td>
                <label >Nama</label>
            </td>
            <td>
                <input type="text" name="nama" placeholder="Masukan Nama">
            </td>
        </tr>
        <tr>
            <td>
                <label>Email</label>
            </td>
            <td>
                <input type="email" name="email" placeholder="Masukan Email">
            </td>
        </tr>
        <tr>
            <td>
                <label > Komentar</label>
            </td>
            <td>
                <textarea name="komentar" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="simpan" value="Simpan">
            </td>
        </tr>
    </table>
    
</form>
    
</body>
</html>