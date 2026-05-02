<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/koneksi.php';
$current_page = 'hasil';

// Get data alternatif dan kriteria
$alternatif_list = getAllRows("SELECT * FROM alternatif ORDER BY no_pendaftar ASC");
$kriteria_list = getAllRows("SELECT * FROM kriteria ORDER BY prioritas ASC");

// Hitung skor seperti di halaman perhitungan
$matriks_keputusan = [];
foreach ($alternatif_list as $alt) {
    $matriks_keputusan[$alt['id']] = [];
    foreach ($kriteria_list as $k) {
        $penilaian = getRow("SELECT nilai FROM penilaian WHERE alternatif_id = {$alt['id']} AND kriteria_id = {$k['id']}");
        $matriks_keputusan[$alt['id']][$k['id']] = $penilaian ? $penilaian['nilai'] : 0;
    }
}

// Get nilai maksimal dan minimal
$kriteria_max = [];
$kriteria_min = [];
foreach ($kriteria_list as $k) {
    $max_nilai = getRow("SELECT MAX(nilai) as max_val FROM penilaian WHERE kriteria_id = {$k['id']}");
    $min_nilai = getRow("SELECT MIN(nilai) as min_val FROM penilaian WHERE kriteria_id = {$k['id']}");
    $kriteria_max[$k['id']] = $max_nilai['max_val'] ?? 0;
    $kriteria_min[$k['id']] = $min_nilai['min_val'] ?? 0;
}

// Hitung skor
$hasil_normalisasi = [];
$skor_akhir_list = [];

foreach ($alternatif_list as $alt) {
    $skor = 0;
    $hasil_normalisasi[$alt['id']] = [];
    
    foreach ($kriteria_list as $k) {
        $nilai = $matriks_keputusan[$alt['id']][$k['id']];
        
        if ($k['tipe'] == 'benefit') {
            $normalisasi_nilai = $kriteria_max[$k['id']] > 0 ? $nilai / $kriteria_max[$k['id']] : 0;
        } else {
            $normalisasi_nilai = $nilai > 0 ? $kriteria_min[$k['id']] / $nilai : 0;
        }
        
        $hasil_normalisasi[$alt['id']][$k['id']] = $normalisasi_nilai;
        $skor += $normalisasi_nilai * ($k['bobot'] ?? 0);
    }
    
    $skor_akhir_list[$alt['id']] = $skor;
}

// Sort dan ranking
arsort($skor_akhir_list);
$ranking = 1;
$hasil_akhir = [];
foreach ($skor_akhir_list as $alt_id => $skor) {
    $hasil_akhir[$alt_id] = [
        'skor' => $skor,
        'ranking' => $ranking++,
        'status' => $ranking <= 11 ? 'Diterima' : 'Ditolak'
    ];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Akhir - SPK Seleksi Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .bg-gray-100 { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <!-- Sidebar -->
        <?php include '../layouts/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 ml-64 min-h-screen">
            <!-- Header -->
            <div class="bg-white shadow-md p-6 flex justify-between items-center no-print">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-trophy text-yellow-600 mr-3"></i>Hasil Akhir Seleksi
                </h1>
                <div class="flex gap-3">
                    <a href="../index.php" class="text-gray-600 hover:text-yellow-600 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <button onclick="window.print()" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                        <i class="fas fa-print mr-2"></i>Cetak PDF
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Judul Laporan -->
                <div class="bg-white rounded-3xl shadow-lg p-8 mb-8 text-center border-b-4 border-yellow-500">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">HASIL AKHIR SELEKSI MAHASISWA</h2>
                    <p class="text-gray-600 text-lg">Sistem Pendukung Keputusan (SPK) - Metode AHP & SAW</p>
                    <p class="text-gray-500 mt-2">Tanggal: <span class="font-semibold"><?php echo date('d F Y', strtotime('now')); ?></span></p>
                </div>

                <!-- Statistik Summary -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-green-100 font-semibold">Diterima</p>
                            <i class="fas fa-check-circle text-3xl opacity-30"></i>
                        </div>
                        <p class="text-4xl font-bold"><?php echo count(array_filter($hasil_akhir, fn($r) => $r['ranking'] <= 10)); ?></p>
                        <p class="text-xs text-green-100 mt-1">Calon Mahasiswa</p>
                    </div>

                    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-red-100 font-semibold">Ditolak</p>
                            <i class="fas fa-times-circle text-3xl opacity-30"></i>
                        </div>
                        <p class="text-4xl font-bold"><?php echo count(array_filter($hasil_akhir, fn($r) => $r['ranking'] > 10)); ?></p>
                        <p class="text-xs text-red-100 mt-1">Calon Mahasiswa</p>
                    </div>

                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-blue-100 font-semibold">Total Peserta</p>
                            <i class="fas fa-users text-3xl opacity-30"></i>
                        </div>
                        <p class="text-4xl font-bold"><?php echo count($alternatif_list); ?></p>
                        <p class="text-xs text-blue-100 mt-1">Peserta Seleksi</p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-purple-100 font-semibold">Total Kriteria</p>
                            <i class="fas fa-list text-3xl opacity-30"></i>
                        </div>
                        <p class="text-4xl font-bold"><?php echo count($kriteria_list); ?></p>
                        <p class="text-xs text-purple-100 mt-1">Kriteria Penilaian</p>
                    </div>
                </div>

                <!-- Tabel Hasil Ranking -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-yellow-600 to-yellow-800 px-6 py-4 text-white">
                        <h2 class="text-2xl font-bold">
                            <i class="fas fa-ranking-star mr-2"></i>Ranking Calon Mahasiswa
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-yellow-50 border-b-2 border-yellow-300">
                                <tr>
                                    <th class="text-center px-6 py-4 font-bold text-gray-700 border-r">RANK</th>
                                    <th class="text-left px-6 py-4 font-bold text-gray-700 border-r">NO PENDAFTAR</th>
                                    <th class="text-left px-6 py-4 font-bold text-gray-700 border-r">NAMA LENGKAP</th>
                                    <th class="text-left px-6 py-4 font-bold text-gray-700 border-r">ASAL SEKOLAH</th>
                                    <th class="text-center px-6 py-4 font-bold text-gray-700 border-r">SKOR AKHIR</th>
                                    <th class="text-center px-6 py-4 font-bold text-gray-700">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-300">
                                <?php 
                                $no = 1;
                                foreach ($hasil_akhir as $alt_id => $result): 
                                    $alt = getRow("SELECT * FROM alternatif WHERE id = $alt_id");
                                    $status = $result['ranking'] <= 10 ? 'Diterima' : 'Ditolak';
                                    $status_badge = $status == 'Diterima' 
                                        ? 'bg-green-100 text-green-700 border-l-4 border-green-500' 
                                        : 'bg-red-100 text-red-700 border-l-4 border-red-500';
                                    $row_bg = $status == 'Diterima' ? 'bg-green-50 hover:bg-green-100' : 'bg-gray-50 hover:bg-gray-100';
                                ?>
                                    <tr class="<?php echo $row_bg; ?> transition">
                                        <td class="text-center px-6 py-4 border-r">
                                            <span class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-sm shadow-lg">
                                                <?php echo $result['ranking']; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-blue-600 border-r"><?php echo $alt['no_pendaftar']; ?></td>
                                        <td class="px-6 py-4 font-semibold text-gray-800 border-r"><?php echo $alt['nama_lengkap']; ?></td>
                                        <td class="px-6 py-4 text-gray-700 border-r"><?php echo $alt['asal_sekolah'] ?: '-'; ?></td>
                                        <td class="px-6 py-4 text-center border-r">
                                            <span class="font-bold text-lg text-gray-800"><?php echo number_format($result['skor'], 4); ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-4 py-2 rounded-lg font-bold text-sm <?php echo $status_badge; ?>">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Daftar Calon yang Diterima -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 text-white">
                        <h2 class="text-2xl font-bold">
                            <i class="fas fa-check-circle mr-2"></i>Calon Mahasiswa yang Diterima
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                            <?php 
                            $terima = array_filter($hasil_akhir, fn($r) => $r['ranking'] <= 10);
                            if (!empty($terima)) {
                                foreach ($terima as $alt_id => $result) {
                                    $alt = getRow("SELECT * FROM alternatif WHERE id = $alt_id");
                            ?>
                                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-4 border-2 border-green-300">
                                    <div class="text-center">
                                        <div class="text-3xl font-bold text-green-600 mb-1"><?php echo $result['ranking']; ?></div>
                                        <div class="font-bold text-gray-800 text-sm line-clamp-2"><?php echo $alt['nama_lengkap']; ?></div>
                                        <div class="text-xs text-gray-600 mt-2"><?php echo $alt['no_pendaftar']; ?></div>
                                        <div class="text-lg font-bold text-green-700 mt-3"><?php echo number_format($result['skor'], 4); ?></div>
                                    </div>
                                </div>
                            <?php 
                                }
                            } else {
                                echo '<div class="col-span-full text-center text-gray-600 py-8">Belum ada calon yang diterima</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Catatan Footer -->
                <div class="bg-white rounded-3xl shadow-lg p-6 border-t-4 border-blue-500">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">
                        <i class="fas fa-note mr-2"></i>Catatan Penting
                    </h3>
                    <ul class="text-gray-700 space-y-2 text-sm">
                        <li><i class="fas fa-circle text-blue-500 text-xs mr-2"></i>Hasil ini dihasilkan dari perhitungan metode SAW (Simple Additive Weighting) dengan bobot dari AHP</li>
                        <li><i class="fas fa-circle text-blue-500 text-xs mr-2"></i>Calon yang diterima adalah 10 peringkat teratas</li>
                        <li><i class="fas fa-circle text-blue-500 text-xs mr-2"></i>Laporan ini dihasilkan pada <?php echo date('d F Y \p\u\k\u\l H:i'); ?></li>
                        <li><i class="fas fa-circle text-blue-500 text-xs mr-2"></i>Untuk verifikasi data, silakan hubungi panitia seleksi</li>
                    </ul>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex gap-4 justify-center mt-8 no-print">
                    <a href="perhitungan.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl transition shadow-lg">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Perhitungan
                    </a>
                    <a href="../index.php" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-8 py-3 rounded-xl transition shadow-lg">
                        <i class="fas fa-home mr-2"></i>Ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
