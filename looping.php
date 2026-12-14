<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perulangan</title>
</head>
<body>
    <h1>Perulangan</h1>
    <!-- dipakai ketika jumlah sudah diketahui -->
    <h3>Perulangan For</h3>
    <?php

    // for(variabel ; kondisi ; increment/decrement) 
     for ($angka = 1; $angka <= 10; $angka++) {
        echo "Perulangan ke-" .$angka." <br>";
     }
    echo "<hr><br>";
     for ($tahun = 2026; $tahun >= 2000; $tahun--){
        echo "Tahun ke-" .$tahun." <br>";
     }
    ?>
<hr>
<!-- dipakai ketika kondisi TRUE -->
    <h3>While</h3>
    <?php
    // variabel
        $bilangan = 1;
        // kondisi
        while( $bilangan <= 5){
            echo "Bilangan ke-" .$bilangan." <br>";
            //increment
            $bilangan++;
        }

    ?>
    <hr>

    <!-- dipakai jika syarat bernilai FALSE -->
    <h3>Do-While</h3>

    <?php
// variabel
    $kalimat = 0;
// statment
    do
    {
        echo "Ulang Kalimat ini";
    }
    //syarat
    while($kalimat > 1);
    ?>
    
    <hr>
    <h1>Latihan While </h1>

    <?php
    $ayam = 10;

    while($ayam >1){
        echo "Ayam turun ".$ayam. ", Mati satu tinggal ".($ayam - 1)." <br>";
        $ayam--;
        
    }
    echo "Ayam turun 1, Mati satu tinggal induknya";


    ?>
    <hr>
    <h1>Latihan Do-While</h1>
    <?php
        $ayam = 10;

        do {
            if ($ayam > 1) {
                echo "Ayam turun $ayam, Mati satu tinggal " . ($ayam - 1) . "<br>";
            } else {
                echo "Ayam turun 1, Mati satu tinggal induknya";
            }

            $ayam--;

        } while ($ayam >= 1);
    ?>
</body>
</html>