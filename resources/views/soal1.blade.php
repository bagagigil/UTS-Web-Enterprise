<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soal 1 - Bootstrap Layout Warna Oranye</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff7ed; /* krem muda */
      font-family: 'Poppins', sans-serif;
    }

    .frame {
      border: 2px solid #dee2e6;
      border-radius: 10px;
      padding: 15px;
      height: 100%;
      box-shadow: 0 3px 6px rgba(0,0,0,0.05);
      transition: 0.2s;
    }

    .frame:hover {
      transform: scale(1.02);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .frame h5 {
      border-bottom: 2px solid #dee2e6;
      padding-bottom: 5px;
      margin-bottom: 10px;
      text-align: center;
      font-weight: 600;
    }

    /* warna per baris */
    .baris1 {
      background-color: #ff8637; /* oranye solid */
      color: white;
    }

    .baris2 {
      background-color: rgba(255, 179, 71, 0.5); /* oranye muda transparan */
    }

    .baris3 {
      background-color: rgba(255, 179, 71, 0.3); /* oranye lebih lembut */
    }

    .scrolling {
      white-space: nowrap;
      overflow: hidden;
      position: relative;
      background: #ffe0b2;
      border-radius: 5px;
      padding: 5px;
    }

    .scrolling .text {
      display: inline-block;
      position: absolute;
      animation: scroll-left 10s linear infinite;
    }

    @keyframes scroll-left {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }

    .blink {
      color: red;
      font-weight: bold;
      animation: blinkAnim 1s step-start infinite;
    }

    @keyframes blinkAnim {
      50% { opacity: 0; }
    }

    .img-thumb {
      width: 100%;
      border-radius: 5px;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <!-- Baris 1 -->
  <div class="row mb-3">
    <div class="col-12">
      <div class="frame baris1">
        <h5>First Frame</h5>
        <p><strong>Name:</strong> Fariz Agil</p>
        <p><strong>Address:</strong> Jl. Contoh No.123, Jakarta</p>
      </div>
    </div>
  </div>

  <!-- Baris 2 -->
  <div class="row mb-3">
    <div class="col-md-6">
      <div class="frame baris2">
        <h5>Second Frame</h5>
        <ul>
          <li>Bachelor of Computer Science</li>
          <li>Experienced in Web Development</li>
          <li>Familiar with Laravel and Bootstrap</li>
          <li>Good Problem Solver</li>
        </ul>
      </div>
    </div>
    <div class="col-md-6">
      <div class="frame baris2">
        <h5>Third Frame</h5>
        <ul>
          <li><a href="https://github.com" target="_blank">GitHub</a></li>
          <li><a href="https://stackoverflow.com" target="_blank">Stack Overflow</a></li>
          <li><a href="https://laravel.com" target="_blank">Laravel</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Baris 3 -->
  <div class="row g-3">
    <div class="col-md-4">
      <div class="frame baris3">
        <h5>Fourth Frame</h5>
        <p>Isi tambahan untuk frame keempat, misalnya deskripsi diri atau hobi.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="frame baris3">
        <h5>Fifth Frame</h5>
        <table class="table table-bordered table-sm">
          <thead class="table-light">
            <tr><th>#</th><th>Item</th><th>Status</th></tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>Tugas A</td><td>Selesai</td></tr>
            <tr><td>2</td><td>Tugas B</td><td>Belum</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-md-4">
      <div class="frame baris3">
        <h5>Sixth Frame</h5>
        <div class="scrolling mb-2">
          <div class="text">✨ Selamat datang di tugas Bootstrap Laravel! ✨</div>
        </div>
        <p class="blink">Reminder: Kumpulkan sebelum deadline!</p>
        <img src="https://via.placeholder.com/300x150.png?text=Sample+Image" class="img-thumb" alt="Sample Image">
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
