<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Java Script</title>
</head>
<body>
    <p id="pesan">Paragraf Utama</p>
    <p id="nama"> </p>
    <h1 id= "nilai"> </h1>
    <h3 id ="hari"></h3>

    <button id ="tombol">Click</button>
    <p id="text">Sebelum di click</p>
    
    <script>
        // mengirim data ke HTML
        document.getElementById("pesan").innerHTML = "Hallo Java Script";

        // mengirim data variable
        // variable string
        let nama ="Yerri";
        document.getElementById("nama").textContent = nama;
        
        // Struktur kondisi
        // variable int atau float atau double
        let nilai = 75.5;

        if (nilai >= 80){
            document.getElementById("nilai").innerHTML = "A";
        }else if (nilai>= 70){
            document.getElementById("nilai").innerHTML = "B";
        }else {
            document.getElementById("nilai").innerHTML = "C";
        }
// lihat log/aktifitas javascript
        console.log(nilai);

        // Switch-case

        let hari = 4;
        switch (hari){
        case 1 : document.getElementById("hari").innerHTML = "Senin" ;break;
        case 2 : document.getElementById("hari").innerHTML = "Selasa" ; break;
        case 3 : document.getElementById("hari").innerHTML = "Rabu" ; break;
        case 4 : document.getElementById("hari").innerHTML = "Kamis" ; break;
        case 5 : document.getElementById("hari").innerHTML = "Jumat" ; break;
        case 6 : document.getElementById("hari").innerHTML = "Sabtu" ; break;
        case 7 : document.getElementById("hari").innerHTML = "Minggu" ; break;

        default: document.getElementById("hari").innerHTML = "Tidak ditemukan"; 
        }       

        // Perulangan
        // For

        for(let i = 1 ; i<=5; i++){
            console.log ("Perulangan Ke-" + i);
        }
        
        //While
         let a = 1;
         while(a<=5){
            console.log("while "+a);
            a++;
         }

        //  DO-While

        let b =1;
        do{
            console.log("do-while "+b);
            b++
        }while (b<=3);

        // Function

        function LuasPersegi(sisi)
        {
            return sisi * sisi;
        }
        let luas = LuasPersegi(10);
        console.log("Luas Persegi " +luas);

        // Aarray dan Object

        const buah =["Apel", "Pisang","Mangga"];
        buah.push ("Jeruk");
        console.log(buah.length);
        console.log (buah[3]);
        console.log (buah[2]);

        const mahasiswa ={
            nama : "Yerri",
            nim : "12345",
            umur : 28
        };

        console.log (mahasiswa.nama);
        console.log (mahasiswa["nim"]);
        console.log(mahasiswa["umur"]);

        // DOM dan Event

        const tombol = document.getElementById("tombol");
        tombol.addEventListener("click", function(){
            document.getElementById("text").innerHTML = "Tombol berhasil di click";
        });
        // console.log(tombol);




    </script>
</body>
</html>