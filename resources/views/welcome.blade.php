<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Halaman Utama - Tugas Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa, #f8f9fa);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .btn-custom {
      width: 100%;
      border-radius: 10px;
      font-weight: 500;
      padding: 10px;
    }
  </style>
</head>
<body>
  <div class="container text-center">
    <div class="card p-5 col-md-5 mx-auto">
      <h2 class="mb-4">TUGAS WEB ENTERPRISE</h2>
      <p class="text-muted mb-4">Pilih salah satu soal untuk dilihat:</p>

      <a href="/soal1" class="btn btn-primary btn-custom mb-3">📘 Lihat Soal 1</a>
      <a href="/soal2" class="btn btn-success btn-custom">🌼 Lihat Soal 2</a>

      <hr class="my-4">
      <small class="text-secondary">By: Fariz Agil | Laravel + Bootstrap</small>
    </div>
  </div>
</body>
</html>
