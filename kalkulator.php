<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Sederhana</title>
</head>
<body>
  <h2>Kalkulator Sederhana</h2>
  
  <input type="number" id="angka1" placeholder="Angka pertama">
  <input type="number" id="angka2" placeholder="Angka kedua">
  <br><br>

  <button id="tambah">Penjumlahan (+)</button>
  <button id="kurang">Pengurangan (-)</button>
  <button id="kali">Perkalian (×)</button>
  <button id="bagi">Pembagian (÷)</button>
  
  <p id="hasil">Hasil: -</p>

  <script>
    const input1 = document.getElementById("angka1");
    const input2 = document.getElementById("angka2");
    const tampilHasil = document.getElementById("hasil");

    // Penjumlahan
    document.getElementById("tambah").addEventListener("click", function () {
      const hasil = Number(input1.value) + Number(input2.value);
      tampilHasil.textContent = "Hasil: " + hasil;
    });

    // Pengurangan
    document.getElementById("kurang").addEventListener("click", function () {
      const hasil = Number(input1.value) - Number(input2.value);
      tampilHasil.textContent = "Hasil: " + hasil;
    });

    // Perkalian
    document.getElementById("kali").addEventListener("click", function () {
      const hasil = Number(input1.value) * Number(input2.value);
      tampilHasil.textContent = "Hasil: " + hasil;
    });

    // Pembagian
    document.getElementById("bagi").addEventListener("click", function () {
      const b = Number(input2.value);
      if (b === 0) {
        tampilHasil.textContent = "Hasil: Tidak bisa dibagi dengan 0";
      } else {
        const hasil = Number(input1.value) / b;
        tampilHasil.textContent = "Hasil: " + hasil;
      }
    });
  </script>
</body>
</html>