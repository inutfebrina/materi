
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dasar PHP</title>
</head>
<body>
    <!-- php in line -->
    <!-- <?= "Hello, World!"; ?> -->

    <?php
        // variabel php 
        // type string
        $nama = "Yerri";
        // type integer
        $umur = 27;
        //type array numerik
        $hobi = array("Membaca", "Menulis", "Berenang");
        //type array asosiatif
        $data = array(
            "nama" => "Yerri",
            "umur" => 27,
            "hobi" => array("Membaca", "Menulis", "Berenang")
        );

        echo "Nama saya " . $nama . ", umur saya " . $umur . " tahun";
        echo "<br>";
        echo "Hobi saya adalah: " . $hobi[1] ;
        echo "<br>";
        echo $data["umur"];

    ?>
</body>
</html>