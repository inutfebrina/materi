<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator PHP</title>
</head>
<body>
    <h1>Operator PHP</h1>
    <?php

    //Assignment Operator
    $x = ($y=5) + 10;
    echo "Assignment Operator:  " . $x;
    echo "<br> <hr>"; 

    //Aritmatika
    $a = 5;
    $b = 15 ;
    $pejumlahan = $a+ $b ;
    $pengurangan = $b - $a;
    $perkalian = $a * $b;
    $pembagian = $b / $a;
    $modulus = $b % $a ;

    echo "Aritmatika Pejumlahan: " .$pejumlahan;
    echo " <br> Aritmatika Pengurangan: " .$pengurangan;
    echo " <br> Aritmatika Perkalian : " .$perkalian;
    echo " <br> Aritmatika Pembagian : " .$pembagian;
    echo " <br> Artimatika Sisa Hasil Bagi : " .$modulus;
    
    echo "<br> <hr>";
    // Assignmen dan Aritmatika
    
    $a = 1;
    $a += 10;

    echo "Assignmen dan Aritmatika: " . $a;
    echo "<br> <hr>";

    //Operator Increment

    $a= 0;
    $a++;

    $b = 10;
    $b--;
    echo "Operator Increment: " .$a;
    echo "<br> Operator Decrement: " .$b;
    echo "<br> <hr>";
    
    // Operator Tenary

    $a = 10;

    echo "Operator Tenary Besar dari: " . $a > 8 ? "Ya" :"Tidak ";
    echo "<br>";
    echo "<br> Operator Tenary Kecil dari: " . $a < 8 ? "Ya" :"Tidak ";
    echo "<br>";
    
    echo "<br> Operator Tenary Besar sama: " . $a >=10 ? "Ya" :"Tidak ";
    echo "<br>";

    echo "<br> Operator Tenaty Kecil sama: " . $a <=10 ? "Ya" :"Tidak ";

    echo "<br><hr>";

    


    ?>
    <p><span style="color:red">
        Soal : Buatlah Operator untuk menampilkan nilai
        Jika Nilai Andi = 80 maka Nilai Hurufnya A dan keterangan nya Lulus 
    <br> Jika Nilai Andi Kurang 80 maka Nilai Huruf nya B dan keteranga Tidak Lulus</span>
        <br>
        hasil 
<br>
        Nilai Andi : 80 
        <br>
        Nilai Huruf : A <br>
        Keterangan : Lulus

        
    </p>
</body>
</html>