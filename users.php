<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Hanya admin yang bisa akses halaman ini
if ($_SESSION['role'] != 'admin') {
    $_SESSION['error'] = "Anda tidak memiliki akses ke halaman ini!";
    header("Location: ../index.php");
    exit;
}

require_once '../config/koneksi.php';
$current_page = 'users';

// Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action == 'tambah') {
        $username = escape($_POST['username']);
        $email = escape($_POST['email']);
        $nama_lengkap = escape($_POST['nama_lengkap']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = escape($_POST['role']);

        // Validasi
        if ($password != $confirm_password) {
            $_SESSION['error'] = "Password tidak cocok!";
        } else if (strlen($password) < 6) {
            $_SESSION['error'] = "Password minimal 6 karakter!";
        } else {
            // Check username sudah ada
            $check = getRow("SELECT id FROM users WHERE username = '$username'");
            if ($check) {
                $_SESSION['error'] = "Username sudah terdaftar!";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                query("INSERT INTO users (username, email, nama_lengkap, password, role) 
                       VALUES ('$username', '$email', '$nama_lengkap', '$password_hash', '$role')");
                $_SESSION['success'] = "User berhasil ditambahkan!";
            }
        }
    }

    if ($action == 'edit') {
        $id = escape($_POST['id']);
        $username = escape($_POST['username']);
        $email = escape($_POST['email']);
        $nama_lengkap = escape($_POST['nama_lengkap']);
        $role = escape($_POST['role']);
        $password = $_POST['password'];

        if (!empty($password)) {
            if (strlen($password) < 6) {
                $_SESSION['error'] = "Password minimal 6 karakter!";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                query("UPDATE users SET username = '$username', email = '$email', nama_lengkap = '$nama_lengkap', 
                       password = '$password_hash', role = '$role' WHERE id = $id");
                $_SESSION['success'] = "User berhasil diperbarui!";
            }
        } else {
            query("UPDATE users SET username = '$username', email = '$email', nama_lengkap = '$nama_lengkap', role = '$role' WHERE id = $id");
            $_SESSION['success'] = "User berhasil diperbarui!";
        }
    }

    if ($action == 'hapus') {
        $id = escape($_POST['id']);
        
        // Cegah hapus user sendiri
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "Anda tidak bisa menghapus akun Anda sendiri!";
        } else {
            query("DELETE FROM users WHERE id = $id");
            $_SESSION['success'] = "User berhasil dihapus!";
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Get semua users
$users_list = getAllRows("SELECT * FROM users ORDER BY created_at DESC");
$edit_data = null;

if (isset($_GET['edit'])) {
    $id = escape($_GET['edit']);
    $edit_data = getRow("SELECT * FROM users WHERE id = $id");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - SPK Seleksi Mahasiswa</title>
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
                    <i class="fas fa-user-cog text-indigo-600 mr-3"></i>Manajemen User
                </h1>
                <a href="../index.php" class="text-gray-600 hover:text-indigo-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Alert Messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl border-l-4 border-green-500 flex items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl border-l-4 border-red-500 flex items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Form Input -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-<?php echo $edit_data ? 'edit' : 'plus'; ?> mr-2"></i><?php echo $edit_data ? 'Edit User' : 'Tambah User'; ?>
                                </h2>
                            </div>

                            <form method="POST" class="p-6 space-y-4">
                                <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'tambah'; ?>">
                                <?php if ($edit_data): ?>
                                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                                <?php endif; ?>

                                <!-- Username -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                                    <input type="text" name="username" 
                                        value="<?php echo $edit_data ? $edit_data['username'] : ''; ?>"
                                        <?php echo $edit_data ? 'readonly class="bg-gray-100"' : ''; ?>
                                        class="w-full px-4 py-2 border-2 border-indigo-300 rounded-lg focus:outline-none focus:border-indigo-600 transition" 
                                        placeholder="admin" required>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" 
                                        value="<?php echo $edit_data ? $edit_data['email'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-indigo-300 rounded-lg focus:outline-none focus:border-indigo-600 transition" 
                                        placeholder="admin@email.com" required>
                                </div>

                                <!-- Nama Lengkap -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" 
                                        value="<?php echo $edit_data ? $edit_data['nama_lengkap'] : ''; ?>"
                                        class="w-full px-4 py-2 border-2 border-indigo-300 rounded-lg focus:outline-none focus:border-indigo-600 transition" 
                                        placeholder="Admin Sistem" required>
                                </div>

                                <!-- Role -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                                    <select name="role" class="w-full px-4 py-2 border-2 border-indigo-300 rounded-lg focus:outline-none focus:border-indigo-600 transition" required>
                                        <option value="admin" <?php echo ($edit_data && $edit_data['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                        <option value="user" <?php echo ($edit_data && $edit_data['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                                    </select>
                                </div>

                                <!-- Password -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password <?php echo !$edit_data ? '' : '<span class="text-xs text-gray-500">(Kosongkan jika tidak ingin ubah)</span>'; ?></label>
                                    <input type="password" name="password" 
                                        class="w-full px-4 py-2 border-2 border-indigo-300 rounded-lg focus:outline-none focus:border-indigo-600 transition" 
                                        placeholder="Masukkan password" 
                                        <?php echo !$edit_data ? 'required' : ''; ?>>
                                </div>

                                <!-- Confirm Password -->
                                <?php if (!$edit_data): ?>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                    <input type="password" name="confirm_password" 
                                        class="w-full px-4 py-2 border-2 border-indigo-300 rounded-lg focus:outline-none focus:border-indigo-600 transition" 
                                        placeholder="Konfirmasi password" required>
                                </div>
                                <?php endif; ?>

                                <!-- Buttons -->
                                <div class="flex gap-2 pt-4">
                                    <button type="submit" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-3 rounded-xl transition shadow-lg">
                                        <i class="fas fa-<?php echo $edit_data ? 'save' : 'plus'; ?> mr-2"></i><?php echo $edit_data ? 'Perbarui' : 'Tambah'; ?>
                                    </button>
                                    <?php if ($edit_data): ?>
                                        <a href="users.php" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-xl transition shadow-lg text-center">
                                            <i class="fas fa-times mr-2"></i>Batal
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right Column: Tabel Users -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 text-white">
                                <h2 class="text-xl font-bold">
                                    <i class="fas fa-list mr-2"></i>Daftar User
                                </h2>
                            </div>

                            <div class="p-6 overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100 border-b-2 border-gray-300">
                                        <tr>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">No</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Username</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Nama Lengkap</th>
                                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Email</th>
                                            <th class="text-center px-4 py-3 font-semibold text-gray-700">Role</th>
                                            <th class="text-center px-4 py-3 font-semibold text-gray-700">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <?php 
                                        $no = 1;
                                        foreach ($users_list as $user): 
                                            $role_badge = $user['role'] == 'admin' 
                                                ? 'bg-red-100 text-red-700' 
                                                : 'bg-blue-100 text-blue-700';
                                            $is_current = $user['id'] == $_SESSION['user_id'];
                                        ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-4 py-3 font-semibold text-gray-600"><?php echo $no++; ?></td>
                                                <td class="px-4 py-3 font-semibold text-indigo-600"><?php echo $user['username']; ?></td>
                                                <td class="px-4 py-3 text-gray-800"><?php echo $user['nama_lengkap']; ?></td>
                                                <td class="px-4 py-3 text-gray-600 text-xs"><?php echo $user['email']; ?></td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $role_badge; ?>">
                                                        <?php echo ucfirst($user['role']); ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-center space-x-2">
                                                    <a href="?edit=<?php echo $user['id']; ?>" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg transition text-xs font-semibold">
                                                        <i class="fas fa-edit mr-1"></i>Edit
                                                    </a>
                                                    <?php if (!$is_current): ?>
                                                        <form method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus user ini?');">
                                                            <input type="hidden" name="action" value="hapus">
                                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition text-xs font-semibold">
                                                                <i class="fas fa-trash mr-1"></i>Hapus
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="inline-block px-3 py-1 text-xs text-gray-500" title="Akun aktif Anda">
                                                            <i class="fas fa-lock"></i> Anda
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($users_list)): ?>
                                            <tr>
                                                <td colspan="6" class="px-4 py-4 text-center text-gray-600">Belum ada user</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="bg-white rounded-3xl shadow-lg p-6 mt-8 border-l-4 border-indigo-500">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">
                        <i class="fas fa-shield-alt text-indigo-600 mr-2"></i>Keamanan Password
                    </h3>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Password di-hash menggunakan algoritma BCRYPT</li>
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Minimum 6 karakter untuk setiap password</li>
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Admin tidak bisa menghapus akun sendiri</li>
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Role admin memiliki akses penuh ke sistem</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
