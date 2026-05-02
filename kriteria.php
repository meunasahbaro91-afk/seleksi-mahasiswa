<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/koneksi.php';
$current_page = 'kriteria';

// Handle POST untuk simpan perbandingan AHP
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'simpan_perbandingan') {
        $kriteria_1 = escape($_POST['kriteria_1']);
        $kriteria_2 = escape($_POST['kriteria_2']);
        $nilai = escape($_POST['nilai']);
        
        // Hapus perbandingan lama jika ada
        query("DELETE FROM perbandingan_ahp WHERE (kriteria_1 = $kriteria_1 AND kriteria_2 = $kriteria_2) OR (kriteria_1 = $kriteria_2 AND kriteria_2 = $kriteria_1)");
        
        // Simpan perbandingan baru
        query("INSERT INTO perbandingan_ahp (kriteria_1, kriteria_2, nilai) VALUES ($kriteria_1, $kriteria_2, $nilai)");
        
        $_SESSION['success'] = "Perbandingan AHP berhasil disimpan!";
    }
    
    if ($action == 'simpan_bobot') {
        $kriteria_id = escape($_POST['kriteria_id']);
        $bobot = escape($_POST['bobot']);
        
        query("UPDATE kriteria SET bobot = $bobot WHERE id = $kriteria_id");
        $_SESSION['success'] = "Bobot kriteria berhasil diperbarui!";
    }
    
    if ($action == 'hitung_konsistensi') {
        // Fungsi perhitungan konsistensi AHP akan ditampilkan di bawah
    }
}

// Get semua kriteria
$kriteria_list = getAllRows("SELECT * FROM kriteria ORDER BY prioritas ASC");
$jumlah_kriteria = count($kriteria_list);

// Get perbandingan AHP
$perbandingan = getAllRows("SELECT * FROM perbandingan_ahp");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kriteria - SPK Seleksi Mahasiswa</title>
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
                    <i class="fas fa-list-check text-blue-600 mr-3"></i>Data Kriteria
                </h1>
                <a href="../index.php" class="text-gray-600 hover:text-blue-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                </a>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Alert Messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl border-l-4 border-green-500">
                        <i class="fas fa-check-circle mr-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Daftar Kriteria -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Card: Tabel Kriteria -->
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-tasks mr-2"></i>Daftar Kriteria
                                </h2>
                            </div>

                            <div class="p-6 overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100 border-b-2 border-gray-300">
                                        <tr>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Kode</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Nama Kriteria</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Tipe</th>
                                            <th class="text-center px-4 py-3 font-semibold text-gray-700">Bobot</th>
                                            <th class="text-center px-4 py-3 font-semibold text-gray-700">Prioritas</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <?php foreach ($kriteria_list as $k): ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-4 py-3 font-semibold text-blue-600"><?php echo $k['kode_kriteria']; ?></td>
                                                <td class="px-4 py-3 text-gray-800"><?php echo $k['nama_kriteria']; ?></td>
                                                <td class="px-4 py-3">
                                                    <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $k['tipe'] == 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                                        <?php echo ucfirst($k['tipe']); ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="px-3 py-1 rounded-lg bg-blue-100 text-blue-700 font-semibold">
                                                        <?php echo $k['bobot'] ? number_format($k['bobot'], 4) : '-'; ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-center text-gray-600"><?php echo $k['prioritas']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Card: Matriks Perbandingan Berpasangan AHP -->
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-chart-bar mr-2"></i>Matriks Perbandingan Berpasangan (AHP)
                                </h2>
                                <p class="text-sm mt-1 text-green-100">Skala 1-9: Sama Penting (1), Agak Lebih (3), Lebih (5), Sangat Lebih (7), Mutlak Lebih (9)</p>
                            </div>

                            <div class="p-6">
                                <form method="POST" class="space-y-4">
                                    <input type="hidden" name="action" value="simpan_perbandingan">
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <!-- Kriteria 1 -->
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                <i class="fas fa-arrow-left text-green-600 mr-1"></i>Kriteria 1
                                            </label>
                                            <select name="kriteria_1" class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition">
                                                <option value="">-- Pilih Kriteria --</option>
                                                <?php foreach ($kriteria_list as $k): ?>
                                                    <option value="<?php echo $k['id']; ?>">
                                                        <?php echo $k['kode_kriteria'] . ' - ' . $k['nama_kriteria']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <!-- Nilai Perbandingan -->
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                <i class="fas fa-balance-scale text-green-600 mr-1"></i>Nilai (1-9)
                                            </label>
                                            <select name="nilai" class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition bg-green-50">
                                                <option value="">-- Pilih --</option>
                                                <option value="1">1 - Sama Penting</option>
                                                <option value="3">3 - Agak Lebih Penting</option>
                                                <option value="5">5 - Lebih Penting</option>
                                                <option value="7">7 - Sangat Lebih Penting</option>
                                                <option value="9">9 - Mutlak Lebih Penting</option>
                                                <option value="2">2 - Nilai Antara 1 & 3</option>
                                                <option value="4">4 - Nilai Antara 3 & 5</option>
                                                <option value="6">6 - Nilai Antara 5 & 7</option>
                                                <option value="8">8 - Nilai Antara 7 & 9</option>
                                            </select>
                                        </div>

                                        <!-- Kriteria 2 -->
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                <i class="fas fa-arrow-right text-green-600 mr-1"></i>Kriteria 2
                                            </label>
                                            <select name="kriteria_2" class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition">
                                                <option value="">-- Pilih Kriteria --</option>
                                                <?php foreach ($kriteria_list as $k): ?>
                                                    <option value="<?php echo $k['id']; ?>">
                                                        <?php echo $k['kode_kriteria'] . ' - ' . $k['nama_kriteria']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="flex gap-3 pt-4">
                                        <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-xl transition shadow-lg">
                                            <i class="fas fa-save mr-2"></i>Simpan Perbandingan
                                        </button>
                                        <button type="button" onclick="hitungKonsistensi()" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg">
                                            <i class="fas fa-check-double mr-2"></i>Cek Konsistensi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Manajemen Bobot -->
                    <div class="space-y-6">
                        <!-- Card: Input Bobot Kriteria -->
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-percent mr-2"></i>Bobot Kriteria
                                </h2>
                            </div>

                            <div class="p-6 space-y-3">
                                <?php foreach ($kriteria_list as $k): ?>
                                    <form method="POST" class="flex gap-2 items-end">
                                        <input type="hidden" name="action" value="simpan_bobot">
                                        <input type="hidden" name="kriteria_id" value="<?php echo $k['id']; ?>">
                                        
                                        <div class="flex-1">
                                            <label class="text-xs font-semibold text-gray-600 block mb-1">
                                                <?php echo $k['kode_kriteria']; ?> - <?php echo substr($k['nama_kriteria'], 0, 20); ?>
                                            </label>
                                            <div class="flex gap-2">
                                                <input type="number" name="bobot" value="<?php echo $k['bobot']; ?>" step="0.0001" min="0" max="1" 
                                                    class="flex-1 px-3 py-2 border-2 border-purple-300 rounded-lg focus:outline-none focus:border-purple-600 transition text-sm" placeholder="0.2000">
                                                <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-2 rounded-lg transition text-sm font-semibold">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                <?php endforeach; ?>

                                <div class="mt-4 p-4 bg-purple-50 rounded-xl border-l-4 border-purple-500">
                                    <p class="text-sm text-gray-700"><strong>Catatan:</strong> Total bobot semua kriteria harus sama dengan 1.0</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Info Konsistensi -->
                        <div id="konsistensi-info" class="bg-white rounded-3xl shadow-lg overflow-hidden hidden">
                            <div class="bg-gradient-to-r from-orange-600 to-orange-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-check-circle mr-2"></i>Hasil Konsistensi
                                </h2>
                            </div>
                            <div id="konsistensi-content" class="p-6 space-y-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function hitungKonsistensi() {
        alert('Fitur Cek Konsistensi AHP akan dihitung secara otomatis.\n\nCR (Consistency Ratio) harus < 0.1 untuk matriks konsisten.');
        // Implementasi perhitungan akan ditambahkan dengan AJAX
    }
    </script>
</body>
</html>
