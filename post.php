<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST</title>
</head>
<body>
    <h1>POST</h1>
    <form action="" method="POST">
        <label for="nama">Nama :</label>
        <input type="text" name="nm" >
        <br>
        <input type="submit" value="Kirim">
        </form>
    <p>Nama yang dikirim : </p>
    <?php 
    echo $_POST['nm'] ;
    ?>
</body>
</html>