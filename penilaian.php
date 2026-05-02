<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/koneksi.php';
$current_page = 'penilaian';

// Handle Update Penilaian
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'update_penilaian') {
        $penilaian_id = escape($_POST['penilaian_id']);
        $nilai = escape($_POST['nilai']);
        
        query("UPDATE penilaian SET nilai = $nilai WHERE id = $penilaian_id");
        $_SESSION['success'] = "Nilai berhasil diperbarui!";
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Get semua alternatif dan kriteria
$alternatif_list = getAllRows("SELECT * FROM alternatif ORDER BY no_pendaftar ASC");
$kriteria_list = getAllRows("SELECT * FROM kriteria ORDER BY prioritas ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penilaian - SPK Seleksi Mahasiswa</title>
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
                    <i class="fas fa-star text-purple-600 mr-3"></i>Data Penilaian
                </h1>
                <a href="../index.php" class="text-gray-600 hover:text-purple-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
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

                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-4 text-white">
                        <h2 class="text-xl font-bold">
                            <i class="fas fa-table mr-2"></i>Matriks Penilaian Alternatif per Kriteria
                        </h2>
                        <p class="text-sm mt-1 text-purple-100">Input nilai setiap calon mahasiswa untuk setiap kriteria (0-100)</p>
                    </div>

                    <div class="p-6 overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead class="bg-gradient-to-r from-purple-100 to-purple-50 border-b-2 border-purple-300">
                                <tr>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700 border-r">No</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700 border-r">No Pendaftar</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700 border-r">Nama Alternatif</th>
                                    
                                    <?php foreach ($kriteria_list as $k): ?>
                                        <th class="text-center px-4 py-3 font-semibold text-gray-700 border-r min-w-[150px]">
                                            <div class="text-xs font-bold text-purple-600"><?php echo $k['kode_kriteria']; ?></div>
                                            <div class="text-xs text-gray-600 line-clamp-2"><?php echo $k['nama_kriteria']; ?></div>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php 
                                $no = 1;
                                foreach ($alternatif_list as $alt): 
                                ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 font-semibold text-gray-600 border-r"><?php echo $no++; ?></td>
                                        <td class="px-4 py-3 text-blue-600 font-semibold border-r"><?php echo $alt['no_pendaftar']; ?></td>
                                        <td class="px-4 py-3 text-gray-800 border-r min-w-[200px]"><?php echo $alt['nama_lengkap']; ?></td>
                                        
                                        <?php foreach ($kriteria_list as $k): ?>
                                            <?php 
                                            // Get atau buat penilaian
                                            $penilaian = getRow("SELECT * FROM penilaian WHERE alternatif_id = {$alt['id']} AND kriteria_id = {$k['id']}");
                                            
                                            if (!$penilaian) {
                                                query("INSERT INTO penilaian (alternatif_id, kriteria_id, nilai) VALUES ({$alt['id']}, {$k['id']}, 0)");
                                                $penilaian = getRow("SELECT * FROM penilaian WHERE alternatif_id = {$alt['id']} AND kriteria_id = {$k['id']}");
                                            }
                                            ?>
                                            <td class="px-4 py-3 border-r">
                                                <form method="POST" class="flex gap-1 items-center group" id="form-penilaian-<?php echo $penilaian['id']; ?>">
                                                    <input type="hidden" name="action" value="update_penilaian">
                                                    <input type="hidden" name="penilaian_id" value="<?php echo $penilaian['id']; ?>">
                                                    
                                                    <input type="number" name="nilai" value="<?php echo $penilaian['nilai']; ?>" 
                                                        step="0.1" min="0" max="100" 
                                                        class="w-full px-2 py-1 border-2 border-purple-200 rounded-lg focus:outline-none focus:border-purple-500 transition text-center font-semibold text-purple-600 bg-purple-50 group-hover:bg-purple-100">
                                                    
                                                    <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded-lg transition text-xs font-semibold hidden group-hover:block" title="Update">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($alternatif_list)): ?>
                                    <tr>
                                        <td colspan="<?php echo 3 + count($kriteria_list); ?>" class="px-4 py-4 text-center text-gray-600">
                                            Belum ada data alternatif. Silakan tambahkan alternatif terlebih dahulu.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Info Box -->
                    <div class="px-6 py-4 bg-purple-50 border-t-2 border-purple-200">
                        <p class="text-sm text-gray-700">
                            <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                            <strong>Panduan:</strong> Klik pada kolom nilai untuk mengedit. Nilai akan ter-update otomatis saat tombol ✓ diklik.
                        </p>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-3xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Total Alternatif</h3>
                            <i class="fas fa-users text-3xl text-blue-500 opacity-20"></i>
                        </div>
                        <p class="text-4xl font-bold text-blue-600"><?php echo count($alternatif_list); ?></p>
                    </div>

                    <div class="bg-white rounded-3xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Total Kriteria</h3>
                            <i class="fas fa-list text-3xl text-green-500 opacity-20"></i>
                        </div>
                        <p class="text-4xl font-bold text-green-600"><?php echo count($kriteria_list); ?></p>
                    </div>

                    <div class="bg-white rounded-3xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Total Penilaian</h3>
                            <i class="fas fa-star text-3xl text-purple-500 opacity-20"></i>
                        </div>
                        <p class="text-4xl font-bold text-purple-600"><?php echo count($alternatif_list) * count($kriteria_list); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
