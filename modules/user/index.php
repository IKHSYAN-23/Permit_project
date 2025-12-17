<?php
// modules/user/index.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin', 'GA', 'ER']);

$db = new Database();
$conn = $db->connect();

// Ambil data user
$query = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - PERSYS</title>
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
                    <a href="../../auth/logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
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
                <nav class="space-y-2">
                    <a href="../../index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-home w-6"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="index.php" class="flex items-center px-4 py-3 bg-blue-50 text-blue-600 rounded-lg font-semibold">
                        <i class="fas fa-users w-6"></i>
                        <span>Data User</span>
                    </a>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <a href="../kategori/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-tags w-6"></i>
                        <span>Kategori Permit</span>
                    </a>
                    <?php endif; ?>
                    
                    <a href="../permit/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-file-alt w-6"></i>
                        <span>Permit</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Data User</h1>
                        <p class="text-gray-600 mt-1">Kelola data pengguna sistem</p>
                    </div>
                    <?php if ($_SESSION['level_user'] == 'Admin'): ?>
                    <a href="add.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i>Tambah User
                    </a>
                    <?php endif; ?>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Share ID</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Nama</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Jabatan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Bagian</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Departemen</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Plant ID</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Level</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                    <?php if ($_SESSION['level_user'] == 'Admin'): ?>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo $row['share_id']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['nama']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['jabatan']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['bagian']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['departemen']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['plant_id']; ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            <?php 
                                            echo $row['level_user'] == 'Admin' ? 'bg-red-100 text-red-800' : 
                                                 ($row['level_user'] == 'GA' ? 'bg-purple-100 text-purple-800' : 
                                                 ($row['level_user'] == 'ER' ? 'bg-green-100 text-green-800' : 
                                                 'bg-blue-100 text-blue-800')); 
                                            ?>">
                                            <?php echo $row['level_user']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            <?php echo $row['status'] == 'on' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                            <?php echo $row['status'] == 'on' ? 'Aktif' : 'Nonaktif'; ?>
                                        </span>
                                    </td>
                                    <?php if ($_SESSION['level_user'] == 'Admin'): ?>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="toggle_status.php?id=<?php echo $row['id']; ?>" 
                                               class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm transition"
                                               onclick="return confirm('Ubah status user ini?')">
                                                <i class="fas fa-power-off"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $db->close(); ?>