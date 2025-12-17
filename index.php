<?php
// index.php
session_start();
require_once 'config/database.php';

checkLogin();

$db = new Database();
$conn = $db->connect();

// Hitung statistik
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE status='on'")->fetch_assoc()['total'];
$total_kategori = $conn->query("SELECT COUNT(*) as total FROM kategori_permit WHERE status='aktif'")->fetch_assoc()['total'];
$total_permit = $conn->query("SELECT COUNT(*) as total FROM permit")->fetch_assoc()['total'];
$my_permit = $conn->query("SELECT COUNT(*) as total FROM permit WHERE user_id=" . $_SESSION['user_id'])->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-white text-2xl mr-3"></i>
                    <span class="text-white text-xl font-bold">PERSYS</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white">
                        <i class="fas fa-user-circle mr-2"></i>
                        <?php echo $_SESSION['nama']; ?> (<?php echo $_SESSION['level_user']; ?>)
                    </span>
                    <a href="auth/logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white h-screen shadow-lg">
            <div class="p-4">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-lg mb-4">
                    <p class="text-sm text-gray-600">Share ID</p>
                    <p class="font-bold text-blue-600"><?php echo $_SESSION['share_id']; ?></p>
                    <p class="text-sm text-gray-600 mt-2">Plant ID</p>
                    <p class="font-semibold"><?php echo $_SESSION['plant_id']; ?></p>
                </div>
                
                <nav class="space-y-2">
                    <a href="index.php" class="flex items-center px-4 py-3 bg-blue-50 text-blue-600 rounded-lg font-semibold">
                        <i class="fas fa-home w-6"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA', 'ER'])): ?>
                    <a href="modules/user/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-users w-6"></i>
                        <span>Data User</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <a href="modules/kategori/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-tags w-6"></i>
                        <span>Kategori Permit</span>
                    </a>
                    <?php endif; ?>
                    
                    <a href="modules/permit/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-file-alt w-6"></i>
                        <span>Permit</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h1>
                <p class="text-gray-600 mb-8">Selamat datang di Sistem Operasi Perizinan</p>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA', 'ER'])): ?>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm">Total User</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $total_users; ?></p>
                            </div>
                            <div class="bg-blue-400 bg-opacity-30 p-4 rounded-full">
                                <i class="fas fa-users text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm">Total Kategori</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $total_kategori; ?></p>
                            </div>
                            <div class="bg-green-400 bg-opacity-30 p-4 rounded-full">
                                <i class="fas fa-tags text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm">Total Permit</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $total_permit; ?></p>
                            </div>
                            <div class="bg-purple-400 bg-opacity-30 p-4 rounded-full">
                                <i class="fas fa-file-alt text-3xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm">Permit Saya</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $my_permit; ?></p>
                            </div>
                            <div class="bg-orange-400 bg-opacity-30 p-4 rounded-full">
                                <i class="fas fa-clipboard-list text-3xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Informasi Pengguna
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <label class="text-sm text-gray-600">Share ID</label>
                                <p class="font-semibold text-gray-800"><?php echo $_SESSION['share_id']; ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-sm text-gray-600">Nama Lengkap</label>
                                <p class="font-semibold text-gray-800"><?php echo $_SESSION['nama']; ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-sm text-gray-600">Jabatan</label>
                                <p class="font-semibold text-gray-800"><?php echo $_SESSION['jabatan']; ?></p>
                            </div>
                        </div>
                        <div>
                            <div class="mb-4">
                                <label class="text-sm text-gray-600">Plant ID</label>
                                <p class="font-semibold text-gray-800"><?php echo $_SESSION['plant_id']; ?></p>
                            </div>
                            <div class="mb-4">
                                <label class="text-sm text-gray-600">Level User</label>
                                <p class="font-semibold text-gray-800">
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                        <?php echo $_SESSION['level_user']; ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $db->close(); ?>