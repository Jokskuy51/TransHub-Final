<?php
$tanggal = $_GET['tanggal'] ?? '2026-01-15';
$moda = $_GET['moda'] ?? 'MRT';

$cmd = "python predict.py $tanggal $moda 2>&1";
$output = shell_exec($cmd);

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Prediksi Penumpang - TRANSHUB</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="icon" type="image/png" href="images/icon.png" />
</head>

<body class="bg-gray-100">
    <!-- Navbar -->
    <header
      class="bg-[#0D1B2A] text-white fixed top-0 left-0 w-full z-50 shadow-md"
    >
      <div
        class="max-w-7xl mx-auto flex justify-between items-center py-6 px-4"
      >
        <div class="flex items-center justify-between h-16">
      <!-- Brand -->
      <div class="flex items-center space-x-2">
        <!-- Ikon -->
        <img src="images/icon.png"class="h-8 w-8">
        <!-- Judul -->
        <span class="text-xl font-semibold text-white-800">
          TRANSHUB
        </span>
      </div>
      </div>
        <nav class="space-x-8">
          <a href="index.php" class="hover:text-[#F97316]">Home</a>
          <a href="index.php" class="hover:text-[#F97316]">Informasi</a>
          <a href="visualisasi.php" class="hover:text-[#F97316]">Visualisasi Data</a>
          <a href="prediksi.php" class="hover:text-[#F97316]">Komparasi Visualisasi Data</a>
          <a href="index.php" class="hover:text-[#F97316]">Tentang Kami</a>
          <a href="index.php" class="hover:text-[#F97316]">Kontak</a>
        </nav>
      </div>
        <h2 class="text-2xl font-semibold mb-6 text-center">Prediksi Jumlah Penumpang Transportasi Umum</h2>
    </header>


<section class="max-w-7xl mx-auto pt-40 px-8 pb-8 grid grid-cols-1 md:grid-cols-2 gap-8">

  <!-- PANEL KIRI -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-bold text-lg mb-4">Prediksi A</h3>

    <form class="predict-form space-y-4" data-target="chartA">
      <input type="date" name="tanggal" required class="w-full border p-2 rounded">
      <select name="moda" class="w-full border p-2 rounded">
        <option>MRT</option>
        <option>TransJakarta</option>
        <option>KRL</option>
        <option>LRT</option>
        <option>Bus Sekolah</option>
        <option>Kapal</option>
      </select>
      <button class="bg-[#F97316] text-white px-4 py-2 rounded w-full">
        Prediksi
      </button>
    </form>

    <canvas id="chartA" class="mt-6"></canvas>
  </div>

  <!-- PANEL KANAN -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-bold text-lg mb-4">Prediksi B</h3>

    <form class="predict-form space-y-4" data-target="chartB">
      <input type="date" name="tanggal" required class="w-full border p-2 rounded">
      <select name="moda" class="w-full border p-2 rounded">
        <option>MRT</option>
        <option>TransJakarta</option>
        <option>KRL</option>
        <option>LRT</option>
        <option>Bus Sekolah</option>
        <option>Kapal</option>
      </select>
      <button class="bg-[#F97316] text-white px-4 py-2 rounded w-full">
        Prediksi
      </button>
    </form>

    <canvas id="chartB" class="mt-6"></canvas>
  </div>

</section>

<script src="js/prediksi.js"></script>
</body>
</html>
