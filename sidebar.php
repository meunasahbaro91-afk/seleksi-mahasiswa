<?php
// Sidebar Navigation
$menu_items = [
   ['icon' => 'fas fa-home', 'label' => 'Dashboard', 'url' => '/seleksi mh/index.php', 'id' => 'dashboard'],
    ['icon' => 'fas fa-list-check', 'label' => 'Data Kriteria', 'url' => '/seleksi mh/pages/kriteria.php', 'id' => 'kriteria'],
    ['icon' => 'fas fa-users', 'label' => 'Data Alternatif', 'url' => '/seleksi mh/pages/alternatif.php', 'id' => 'alternatif'],
    ['icon' => 'fas fa-star', 'label' => 'Data Penilaian', 'url' => '/seleksi mh/pages/penilaian.php', 'id' => 'penilaian'],
    ['icon' => 'fas fa-calculator', 'label' => 'Perhitungan', 'url' => '/seleksi mh/pages/perhitungan.php', 'id' => 'perhitungan'],
    ['icon' => 'fas fa-trophy', 'label' => 'Hasil Akhir', 'url' => '/seleksi mh/pages/hasil.php', 'id' => 'hasil'],
    ['icon' => 'fas fa-user-cog', 'label' => 'Manajemen User', 'url' => '/seleksi mh/pages/users.php', 'id' => 'users'],
];
?>

<div class="w-64 bg-slate-900 text-white min-h-screen fixed left-0 top-0 shadow-2xl">
    <!-- Logo -->
    <div class="p-6 border-b border-slate-700">
        <div class="flex items-center space-x-3">
            <div class="bg-blue-500 rounded-full p-3">
                <i class="fas fa-brain text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold">SPK Decision</h1>
                <p class="text-xs text-slate-400">Seleksi Mahasiswa</p>
            </div>
        </div>
    </div>

    <!-- Menu Items -->
    <nav class="p-4 space-y-2">
        <?php foreach ($menu_items as $item): 
            $is_active = basename($_SERVER['PHP_SELF']) === basename($item['url']) || 
                         (isset($current_page) && $current_page === $item['id']);
        ?>
            <a href="<?php echo ($is_active && !isset($current_page)) ? '#' : $item['url']; ?>" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 <?php echo $is_active ? 'bg-blue-600 shadow-lg' : 'hover:bg-slate-800'; ?>">
                <i class="<?php echo $item['icon']; ?> text-lg"></i>
                <span class="font-medium"><?php echo $item['label']; ?></span>
                <?php if ($is_active): ?>
                    <i class="fas fa-arrow-right ml-auto text-blue-300"></i>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Footer -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700 bg-slate-800">
        <div class="text-xs text-slate-400 space-y-1">
            <p><strong>User:</strong> <?php echo $_SESSION['nama_lengkap'] ?? 'Guest'; ?></p>
            <p><strong>Role:</strong> <?php echo ucfirst($_SESSION['role'] ?? 'user'); ?></p>
            <a href="logout.php" class="block mt-3 w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-center font-semibold transition">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </div>
    </div>
</div>
