<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="justify-content-center align-items-center">
        <div class="container mt-4 bg-info p-4 rounded shadow" style="width: 400px;">
            <h1>Login</h1>
            <form method="POST" action="">
                <label for="" class="form-label mt-2">Username</label>
                <input class="form-control" type="text" name="username">
                <label for="" class="form-label mt-2">Password</label>
                <input class="form-control" type="password" name="password">
                <input class="btn btn-success mt-2" type="submit" name="submit" value="Login">
            </form>
        </div>
    </div>
</body> 
<?php
include "koneksi.php";
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = mysqli_query($con, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($sql);
    if ($cek > 0) {
        session_start();
        $_SESSION['username'] = $username;
        header("Location:index.php?page=home");
    } else {
        echo "Username atau Password Salah";
    }
}
?>
<script src="bootstrap.js"></script>

</html>