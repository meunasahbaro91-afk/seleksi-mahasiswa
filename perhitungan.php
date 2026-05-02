<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/koneksi.php';
$current_page = 'perhitungan';

// Get data
$alternatif_list = getAllRows("SELECT * FROM alternatif ORDER BY no_pendaftar ASC");
$kriteria_list = getAllRows("SELECT * FROM kriteria ORDER BY prioritas ASC");
$penilaian_data = getAllRows("SELECT * FROM penilaian");

// Fungsi Normalisasi SAW
function normalisasi($nilai, $tipe) {
    // Untuk benefit: divisi dengan nilai maksimal
    // Untuk cost: divisi nilai minimal dengan nilai
    return $nilai; // Placeholder, akan dihitung lebih detail
}

// Build matriks keputusan
$matriks_keputusan = [];
foreach ($alternatif_list as $alt) {
    $matriks_keputusan[$alt['id']] = [];
    foreach ($kriteria_list as $k) {
        $penilaian = getRow("SELECT nilai FROM penilaian WHERE alternatif_id = {$alt['id']} AND kriteria_id = {$k['id']}");
        $matriks_keputusan[$alt['id']][$k['id']] = $penilaian ? $penilaian['nilai'] : 0;
    }
}

// Get nilai maksimal dan minimal untuk setiap kriteria
$kriteria_max = [];
$kriteria_min = [];
foreach ($kriteria_list as $k) {
    $max_nilai = getRow("SELECT MAX(nilai) as max_val FROM penilaian WHERE kriteria_id = {$k['id']}");
    $min_nilai = getRow("SELECT MIN(nilai) as min_val FROM penilaian WHERE kriteria_id = {$k['id']}");
    $kriteria_max[$k['id']] = $max_nilai['max_val'] ?? 0;
    $kriteria_min[$k['id']] = $min_nilai['min_val'] ?? 0;
}

// Normalisasi dan hitung skor akhir
$hasil_normalisasi = [];
$skor_akhir_list = [];

foreach ($alternatif_list as $alt) {
    $skor = 0;
    $hasil_normalisasi[$alt['id']] = [];
    
    foreach ($kriteria_list as $k) {
        $nilai = $matriks_keputusan[$alt['id']][$k['id']];
        
        // Normalisasi
        if ($k['tipe'] == 'benefit') {
            // Benefit: nilai / max
            $normalisasi_nilai = $kriteria_max[$k['id']] > 0 ? $nilai / $kriteria_max[$k['id']] : 0;
        } else {
            // Cost: min / nilai
            $normalisasi_nilai = $nilai > 0 ? $kriteria_min[$k['id']] / $nilai : 0;
        }
        
        $hasil_normalisasi[$alt['id']][$k['id']] = $normalisasi_nilai;
        
        // Kalikan dengan bobot
        $skor += $normalisasi_nilai * ($k['bobot'] ?? 0);
    }
    
    $skor_akhir_list[$alt['id']] = $skor;
}

// Sort dan assign ranking
arsort($skor_akhir_list);
$ranking = 1;
$hasil_akhir = [];
foreach ($skor_akhir_list as $alt_id => $skor) {
    $hasil_akhir[$alt_id] = [
        'skor' => $skor,
        'ranking' => $ranking++
    ];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan - SPK Seleksi Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <!-- Sidebar -->
        <?php include '../layouts/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 ml-64 min-h-screen">
            <!-- Header -->
            <div class="bg-white shadow-md p-6 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-calculator text-orange-600 mr-3"></i>Perhitungan SAW
                </h1>
                <a href="../index.php" class="text-gray-600 hover:text-orange-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-6">
                <!-- Step 1: Matriks Keputusan -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 text-white">
                        <h2 class="text-xl font-bold">
                            <i class="fas fa-table mr-2"></i>Step 1: Matriks Keputusan (Nilai Asli)
                        </h2>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead class="bg-blue-50 border-b-2 border-blue-300">
                                <tr>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">No</th>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">Alternatif</th>
                                    <?php foreach ($kriteria_list as $k): ?>
                                        <th class="text-center px-4 py-2 font-semibold text-gray-700 border-r text-xs">
                                            <?php echo $k['kode_kriteria']; ?><br>
                                            <span class="font-normal text-gray-600"><?php echo $k['tipe'] == 'benefit' ? '↑' : '↓'; ?></span>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php $no = 1; foreach ($alternatif_list as $alt): ?>
                                    <tr class="hover:bg-blue-50">
                                        <td class="px-4 py-2 font-semibold text-gray-600 border-r"><?php echo $no++; ?></td>
                                        <td class="px-4 py-2 font-semibold text-blue-600 border-r"><?php echo $alt['no_pendaftar']; ?></td>
                                        <?php foreach ($kriteria_list as $k): ?>
                                            <td class="px-4 py-2 text-center font-semibold text-gray-700 border-r bg-blue-50">
                                                <?php echo number_format($matriks_keputusan[$alt['id']][$k['id']], 2); ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 2: Normalisasi -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 text-white">
                        <h2 class="text-xl font-bold">
                            <i class="fas fa-compress mr-2"></i>Step 2: Normalisasi (Pembagian dengan Max/Min)
                        </h2>
                        <p class="text-sm mt-1 text-green-100">Benefit: nilai / max_nilai | Cost: min_nilai / nilai</p>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead class="bg-green-50 border-b-2 border-green-300">
                                <tr>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">No</th>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">Alternatif</th>
                                    <?php foreach ($kriteria_list as $k): ?>
                                        <th class="text-center px-4 py-2 font-semibold text-gray-700 border-r text-xs">
                                            <?php echo $k['kode_kriteria']; ?>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php $no = 1; foreach ($alternatif_list as $alt): ?>
                                    <tr class="hover:bg-green-50">
                                        <td class="px-4 py-2 font-semibold text-gray-600 border-r"><?php echo $no++; ?></td>
                                        <td class="px-4 py-2 font-semibold text-green-600 border-r"><?php echo $alt['no_pendaftar']; ?></td>
                                        <?php foreach ($kriteria_list as $k): ?>
                                            <td class="px-4 py-2 text-center text-sm font-semibold text-gray-700 border-r bg-green-50">
                                                <?php echo number_format($hasil_normalisasi[$alt['id']][$k['id']], 4); ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 3: Bobot Kriteria -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-4 text-white">
                        <h2 class="text-xl font-bold">
                            <i class="fas fa-percent mr-2"></i>Step 3: Bobot Kriteria (AHP)
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                            <?php foreach ($kriteria_list as $k): ?>
                                <div class="bg-purple-50 rounded-2xl p-4 border-2 border-purple-200 text-center">
                                    <div class="text-xs font-bold text-purple-600 mb-2"><?php echo $k['kode_kriteria']; ?></div>
                                    <div class="text-2xl font-bold text-purple-800"><?php echo number_format($k['bobot'] ?? 0, 4); ?></div>
                                    <div class="text-xs text-gray-600 mt-2"><?php echo number_format(($k['bobot'] ?? 0) * 100, 2); ?>%</div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Skor Akhir (Perkalian Normalisasi × Bobot) -->
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-600 to-orange-800 px-6 py-4 text-white">
                        <h2 class="text-xl font-bold">
                            <i class="fas fa-star mr-2"></i>Step 4: Skor Akhir (Normalisasi × Bobot)
                        </h2>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-orange-50 border-b-2 border-orange-300">
                                <tr>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">Ranking</th>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">No Pendaftar</th>
                                    <th class="text-left px-4 py-2 font-semibold text-gray-700 border-r">Nama Alternatif</th>
                                    <th class="text-center px-4 py-2 font-semibold text-gray-700 border-r">Skor Akhir</th>
                                    <th class="text-center px-4 py-2 font-semibold text-gray-700">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($hasil_akhir as $alt_id => $result): 
                                    $alt = getRow("SELECT * FROM alternatif WHERE id = $alt_id");
                                    $status = $result['ranking'] <= 10 ? 'Diterima' : 'Ditolak';
                                    $status_color = $status == 'Diterima' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                                ?>
                                    <tr class="hover:bg-orange-50">
                                        <td class="px-4 py-2 text-center font-bold">
                                            <span class="inline-block bg-orange-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm">
                                                <?php echo $result['ranking']; ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 font-semibold text-blue-600 border-r"><?php echo $alt['no_pendaftar']; ?></td>
                                        <td class="px-4 py-2 text-gray-800 border-r"><?php echo $alt['nama_lengkap']; ?></td>
                                        <td class="px-4 py-2 text-center border-r">
                                            <span class="font-bold text-lg text-orange-600"><?php echo number_format($result['skor'], 4); ?></span>
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $status_color; ?>">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Summary -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm">Diterima</p>
                                <p class="text-3xl font-bold"><?php echo count(array_filter($hasil_akhir, fn($r) => $r['ranking'] <= 10)); ?></p>
                            </div>
                            <i class="fas fa-check-circle text-5xl opacity-20"></i>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-red-100 text-sm">Ditolak</p>
                                <p class="text-3xl font-bold"><?php echo count(array_filter($hasil_akhir, fn($r) => $r['ranking'] > 10)); ?></p>
                            </div>
                            <i class="fas fa-times-circle text-5xl opacity-20"></i>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm">Total Peserta</p>
                                <p class="text-3xl font-bold"><?php echo count($alternatif_list); ?></p>
                            </div>
                            <i class="fas fa-users text-5xl opacity-20"></i>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex gap-4 justify-center mb-8">
                    <a href="hasil.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl transition shadow-lg">
                        <i class="fas fa-arrow-right mr-2"></i>Lihat Hasil Akhir
                    </a>
                    <button onclick="window.print()" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-8 py-3 rounded-xl transition shadow-lg">
                        <i class="fas fa-print mr-2"></i>Cetak Perhitungan
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
