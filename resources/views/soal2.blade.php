<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soal 2 - DOM Manipulation (Keranjang Bunga)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      transition: background-color 0.4s ease;
    }

    h2 {
      text-align: center;
      margin: 20px 0;
      font-weight: 600;
    }

    /* bunga di atas */
    #top-flowers {
      display: flex;
      justify-content: flex-start;
      align-items: center;
      gap: 30px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }

    .flower {
      width: 220px;
      height:220px;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      border-radius: 10px;
    }

    .flower:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* paragraf teks */
    #sampleText {
      text-align: center;
      font-size: 20px;
      font-weight: 500;
      background-color: #ffffff;
      padding: 10px 15px;
      border-radius: 8px;
      display: inline-block;
    }

    /* tombol */
    #controls {
      text-align: center;
      margin: 20px 0;
    }

    /* keranjang */
    #cart {
      min-height: 150px;
      border: 3px dashed #adb5bd;
      background: #fff;
      border-radius: 10px;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
      padding: 20px;
    }

    #cart img {
      width: 120px;
      cursor: pointer;
      border-radius: 10px;
      transition: transform 0.2s ease;
    }

    #cart img:hover {
      transform: scale(1.1);
    }
  </style>
</head>
<body>
  <div class="container py-4">

    <!-- Gambar bunga di atas -->
    <div id="top-flowers">
      <img src="{{ asset('images/flowers1.jpeg') }}" class="flower" alt="flower1">
      <img src="{{ asset('images/flowers2.jpeg') }}" class="flower" alt="flower2">
      <img src="{{ asset('images/flowers3.jpeg') }}" class="flower" alt="flower3">
    </div>

    <!-- Paragraf dan tombol -->
    <div class="text-center">
      <p id="sampleText">Klik bunga di atas untuk menambahkannya ke keranjang di bawah!</p>
    </div>

    <div id="controls">
      <button id="textColorBtn" class="btn btn-primary btn-sm me-2">Ganti Warna Teks</button>
      <button id="bgColorBtn" class="btn btn-danger btn-sm">Ganti Warna Background</button>
    </div>

    <hr>

    <h5 class="text-center mb-2">Keranjang Bunga</h5>
    <div id="cart">
      <span class="text-muted">Keranjang kosong...</span>
    </div>

  </div>

  <script>
    const flowers = document.querySelectorAll('.flower');
    const cart = document.getElementById('cart');
    const text = document.getElementById('sampleText');

    // klik bunga untuk tambah ke keranjang
    flowers.forEach(flower => {
      flower.addEventListener('click', () => {
        const clone = flower.cloneNode(true);
        clone.addEventListener('click', () => clone.remove()); // klik di keranjang = hapus
        if (cart.querySelector('.text-muted')) cart.innerHTML = '';
        cart.appendChild(clone);
      });
    });

    // tombol ubah warna teks
    document.getElementById('textColorBtn').addEventListener('click', () => {
      const color = prompt("Masukkan warna teks (contoh: red, #ff0000):");
      if (color) text.style.color = color;
    });

    // tombol ubah warna background seluruh halaman
    document.getElementById('bgColorBtn').addEventListener('click', () => {
      const color = prompt("Masukkan warna background halaman (contoh: lightblue, #ffcccc):");
      if (color) document.body.style.backgroundColor = color;
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
