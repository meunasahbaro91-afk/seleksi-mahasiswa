<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/koneksi.php';
$current_page = 'alternatif';

// Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action == 'tambah') {
        $no_pendaftar = escape($_POST['no_pendaftar']);
        $nama_lengkap = escape($_POST['nama_lengkap']);
        $email = escape($_POST['email']);
        $no_telepon = escape($_POST['no_telepon']);
        $asal_sekolah = escape($_POST['asal_sekolah']);
        $nilai_un = escape($_POST['nilai_un']);
        $nilai_skd = escape($_POST['nilai_skd']);

        $check = getRow("SELECT id FROM alternatif WHERE no_pendaftar = '$no_pendaftar'");
        
        if ($check) {
            $_SESSION['error'] = "No pendaftar sudah terdaftar!";
        } else {
            query("INSERT INTO alternatif (no_pendaftar, nama_lengkap, email, no_telepon, asal_sekolah, nilai_un, nilai_skd) 
                   VALUES ('$no_pendaftar', '$nama_lengkap', '$email', '$no_telepon', '$asal_sekolah', $nilai_un, $nilai_skd)");
            $_SESSION['success'] = "Data calon mahasiswa berhasil ditambahkan!";
        }
    }

    if ($action == 'edit') {
        $id = escape($_POST['id']);
        $nama_lengkap = escape($_POST['nama_lengkap']);
        $email = escape($_POST['email']);
        $no_telepon = escape($_POST['no_telepon']);
        $asal_sekolah = escape($_POST['asal_sekolah']);
        $nilai_un = escape($_POST['nilai_un']);
        $nilai_skd = escape($_POST['nilai_skd']);

        query("UPDATE alternatif SET nama_lengkap = '$nama_lengkap', email = '$email', no_telepon = '$no_telepon', 
               asal_sekolah = '$asal_sekolah', nilai_un = $nilai_un, nilai_skd = $nilai_skd WHERE id = $id");
        $_SESSION['success'] = "Data calon mahasiswa berhasil diperbarui!";
    }

    if ($action == 'hapus') {
        $id = escape($_POST['id']);
        query("DELETE FROM alternatif WHERE id = $id");
        $_SESSION['success'] = "Data calon mahasiswa berhasil dihapus!";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Get semua alternatif
$alternatif_list = getAllRows("SELECT * FROM alternatif ORDER BY created_at DESC");
$edit_data = null;

if (isset($_GET['edit'])) {
    $id = escape($_GET['edit']);
    $edit_data = getRow("SELECT * FROM alternatif WHERE id = $id");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alternatif - SPK Seleksi Mahasiswa</title>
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
                    <i class="fas fa-users text-green-600 mr-3"></i>Data Alternatif
                </h1>
                <a href="../index.php" class="text-gray-600 hover:text-green-600 transition">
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
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl border-l-4 border-red-500">
                        <i class="fas fa-exclamation-circle mr-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Form Input -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-<?php echo $edit_data ? 'edit' : 'plus'; ?> mr-2"></i><?php echo $edit_data ? 'Edit Data' : 'Tambah Data'; ?>
                                </h2>
                            </div>

                            <form method="POST" class="p-6 space-y-4">
                                <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'tambah'; ?>">
                                <?php if ($edit_data): ?>
                                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                                <?php endif; ?>

                                <!-- No Pendaftar -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">No Pendaftar</label>
                                    <input type="text" name="no_pendaftar" 
                                        value="<?php echo $edit_data ? $edit_data['no_pendaftar'] : ''; ?>"
                                        <?php echo $edit_data ? 'readonly class="bg-gray-100"' : ''; ?> 
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="A001" required>
                                </div>

                                <!-- Nama Lengkap -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" 
                                        value="<?php echo $edit_data ? $edit_data['nama_lengkap'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="John Doe" required>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" 
                                        value="<?php echo $edit_data ? $edit_data['email'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="john@email.com">
                                </div>

                                <!-- No Telepon -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">No Telepon</label>
                                    <input type="text" name="no_telepon" 
                                        value="<?php echo $edit_data ? $edit_data['no_telepon'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="08123456789">
                                </div>

                                <!-- Asal Sekolah -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Asal Sekolah</label>
                                    <input type="text" name="asal_sekolah" 
                                        value="<?php echo $edit_data ? $edit_data['asal_sekolah'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="SMA Negeri 1">
                                </div>

                                <!-- Nilai UN -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nilai UN</label>
                                    <input type="number" name="nilai_un" step="0.01" min="0" max="100"
                                        value="<?php echo $edit_data ? $edit_data['nilai_un'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="75.50">
                                </div>

                                <!-- Nilai SKD -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nilai SKD</label>
                                    <input type="number" name="nilai_skd" step="0.01" min="0" max="100"
                                        value="<?php echo $edit_data ? $edit_data['nilai_skd'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-green-300 rounded-lg focus:outline-none focus:border-green-600 transition" 
                                        placeholder="80.00">
                                </div>

                                <!-- Buttons -->
                                <div class="flex gap-2 pt-4">
                                    <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-xl transition shadow-lg">
                                        <i class="fas fa-<?php echo $edit_data ? 'save' : 'plus'; ?> mr-2"></i><?php echo $edit_data ? 'Perbarui' : 'Simpan'; ?>
                                    </button>
                                    <?php if ($edit_data): ?>
                                        <a href="alternatif.php" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-xl transition shadow-lg text-center">
                                            <i class="fas fa-times mr-2"></i>Batal
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right Column: Tabel Alternatif -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-list mr-2"></i>Daftar Calon Mahasiswa
                                </h2>
                            </div>

                            <div class="p-6 overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100 border-b-2 border-gray-300">
                                        <tr>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">No</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">No Pendaftar</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Nama</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Email</th>
                                            <th class="text-center px-4 py-3 font-semibold text-gray-700">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <?php 
                                        $no = 1;
                                        foreach ($alternatif_list as $alt): 
                                        ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-4 py-3 font-semibold text-gray-600"><?php echo $no++; ?></td>
                                                <td class="px-4 py-3 text-blue-600 font-semibold"><?php echo $alt['no_pendaftar']; ?></td>
                                                <td class="px-4 py-3 text-gray-800"><?php echo $alt['nama_lengkap']; ?></td>
                                                <td class="px-4 py-3 text-gray-600"><?php echo $alt['email']; ?></td>
                                                <td class="px-4 py-3 text-center space-x-2">
                                                    <a href="?edit=<?php echo $alt['id']; ?>" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg transition text-xs font-semibold">
                                                        <i class="fas fa-edit mr-1"></i>Edit
                                                    </a>
                                                    <form method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus data ini?');">
                                                        <input type="hidden" name="action" value="hapus">
                                                        <input type="hidden" name="id" value="<?php echo $alt['id']; ?>">
                                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition text-xs font-semibold">
                                                            <i class="fas fa-trash mr-1"></i>Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($alternatif_list)): ?>
                                            <tr>
                                                <td colspan="5" class="px-4 py-4 text-center text-gray-600">Belum ada data alternatif</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
