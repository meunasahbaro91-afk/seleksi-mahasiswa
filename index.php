<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';
$current_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Seleksi Mahasiswa - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <!-- Sidebar -->
        <?php include 'layouts/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 ml-64 min-h-screen">
            <!-- Header -->
            <div class="bg-white shadow-md p-6 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-chart-line text-blue-600 mr-3"></i>Dashboard SPK
                </h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></span>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Card: Data Kriteria -->
                    <a href="pages/kriteria.php" class="group">
                        <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-300 border-l-4 border-blue-500">
                            <div class="flex items-center justify-between mb-4">
                                <i class="fas fa-list-check text-4xl text-blue-500 group-hover:text-blue-600"></i>
                                <span class="text-3xl font-bold text-gray-300">1</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Data Kriteria</h3>
                            <p class="text-gray-600 text-sm">Kelola kriteria dan AHP</p>
                        </div>
                    </a>

                    <!-- Card: Data Alternatif -->
                    <a href="pages/alternatif.php" class="group">
                        <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-300 border-l-4 border-green-500">
                            <div class="flex items-center justify-between mb-4">
                                <i class="fas fa-users text-4xl text-green-500 group-hover:text-green-600"></i>
                                <span class="text-3xl font-bold text-gray-300">2</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Data Alternatif</h3>
                            <p class="text-gray-600 text-sm">Calon mahasiswa</p>
                        </div>
                    </a>

                    <!-- Card: Data Penilaian -->
                    <a href="pages/penilaian.php" class="group">
                        <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-300 border-l-4 border-purple-500">
                            <div class="flex items-center justify-between mb-4">
                                <i class="fas fa-star text-4xl text-purple-500 group-hover:text-purple-600"></i>
                                <span class="text-3xl font-bold text-gray-300">3</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Data Penilaian</h3>
                            <p class="text-gray-600 text-sm">Input nilai mahasiswa</p>
                        </div>
                    </a>

                    <!-- Card: Perhitungan & Hasil -->
                    <a href="pages/perhitungan.php" class="group">
                        <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-300 border-l-4 border-orange-500">
                            <div class="flex items-center justify-between mb-4">
                                <i class="fas fa-calculator text-4xl text-orange-500 group-hover:text-orange-600"></i>
                                <span class="text-3xl font-bold text-gray-300">4</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Perhitungan</h3>
                            <p class="text-gray-600 text-sm">SAW & Ranking</p>
                        </div>
                    </a>
                </div>

                <!-- Info Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Statistik -->
                    <div class="bg-white rounded-3xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-chart-pie text-blue-600 mr-2"></i>Statistik
                        </h3>
                        <div class="space-y-3">
                            <?php
                            $kriteria_count = getRow("SELECT COUNT(*) as total FROM kriteria");
                            $alternatif_count = getRow("SELECT COUNT(*) as total FROM alternatif");
                            ?>
                            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-xl">
                                <span class="text-gray-700">Jumlah Kriteria</span>
                                <span class="text-2xl font-bold text-blue-600"><?php echo $kriteria_count['total']; ?></span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded-xl">
                                <span class="text-gray-700">Jumlah Alternatif</span>
                                <span class="text-2xl font-bold text-green-600"><?php echo $alternatif_count['total']; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="bg-white rounded-3xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-link text-purple-600 mr-2"></i>Quick Links
                        </h3>
                        <div class="space-y-2">
                            <a href="pages/kriteria.php" class="block p-3 bg-purple-50 hover:bg-purple-100 rounded-xl text-purple-700 font-semibold transition">
                                <i class="fas fa-chevron-right mr-2"></i>Kelola Kriteria
                            </a>
                            <a href="pages/alternatif.php" class="block p-3 bg-blue-50 hover:bg-blue-100 rounded-xl text-blue-700 font-semibold transition">
                                <i class="fas fa-chevron-right mr-2"></i>Kelola Alternatif
                            </a>
                            <a href="pages/hasil.php" class="block p-3 bg-green-50 hover:bg-green-100 rounded-xl text-green-700 font-semibold transition">
                                <i class="fas fa-chevron-right mr-2"></i>Lihat Hasil Akhir
                            </a>
                        </div>
                    </div>

                    <!-- Informasi -->
                    <div class="bg-white rounded-3xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-info-circle text-orange-600 mr-2"></i>Informasi
                        </h3>
                        <div class="text-sm text-gray-600 space-y-2">
                            <p><strong>Sistem:</strong> SPK Seleksi Mahasiswa</p>
                            <p><strong>Metode:</strong> AHP & SAW</p>
                            <p><strong>Versi:</strong> 1.0.0</p>
                            <p><strong>User:</strong> <?php echo $_SESSION['role']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
