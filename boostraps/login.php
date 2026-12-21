<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="justify-content-center align-item-center">
        <div class="container mt-4 p-4 bg-primary bg-gradient rounded text-white" style="width:500px;">
            <h1> Form Login</h1>
            <form action="" method="POST" >
                <label class="form-label mt-4">Username</label>
                <input type ="text" class="form-control" placeholder="Masukan Username" name ="username"> 
                <label class="form-label mt-4"> Password</label>
                <input type="password" class="form-control" placeholder ="Masukan Password" name="password">
                <input type="submit" class="btn btn-light mt-4" value="Login" name="login">
            </form>
            </div>
        </div>
<?php
include ("koneksi.php");
if(isset($_POST['login'])){
    $username= $_POST['username'];
    $password= $_POST['password'];

    $sql = mysqli_query($con, "SELECT * FROM user 
    WHERE username = '$username' AND password = '$password'");
    $cek = mysqli_num_rows($sql);
     $data= mysqli_fetch_assoc($sql);
    if($cek > 0){
        
    
        session_start();
        $_SESSION['username'] = $username;

         $_SESSION['nama_lengkap'] =  $data['nama_lengkap'];

        header("Location:index.php");
    }else{
        echo "Username atau Password Salah";
    }
}        
?>

</body>
</html>