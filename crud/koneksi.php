<?php

// servername, username, password, database name
$con = mysqli_connect("localhost", "root", "", "db_bukutamu");
if (!($con)) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>