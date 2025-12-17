<?php
// modules/permit/index.php
session_start();
require_once '../../config/database.php';

checkLogin();

$db = new Database();
$conn = $db->connect();

// Query berdasarkan level user
if ($_SESSION['level_user'] == 'User') {
    $query = "SELECT p.*, k.nama_kategori, k.kode_kategori, u.nama as nama_user 
              FROM permit p 
              JOIN kategori_permit k ON p.kategori_id = k.id 
              JOIN users u ON p.user_id = u.id 
              WHERE p.user_id = " . $_SESSION['user_id'] . " 
              ORDER BY p.created_at DESC";
} else {
    $query = "SELECT p.*, k.nama_kategori, k.kode_kategori, u.nama as nama_user 
              FROM permit p 
              JOIN kategori_permit k ON p.kategori_id = k.id 
              JOIN users u ON p.user_id = u.id 
              ORDER BY p.created_at DESC";
}

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permit - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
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
        <div class="w-64 bg-white h-screen shadow-lg">
            <div class="p-4">
                <nav class="space-y-2">
                    <a href="../../index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-home w-6"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA', 'ER'])): ?>
                    <a href="../user/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-users w-6"></i>
                        <span>Data User</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <a href="../kategori/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-tags w-6"></i>
                        <span>Kategori Permit</span>
                    </a>
                    <?php endif; ?>
                    
                    <a href="index.php" class="flex items-center px-4 py-3 bg-blue-50 text-blue-600 rounded-lg font-semibold">
                        <i class="fas fa-file-alt w-6"></i>
                        <span>Permit</span>
                    </a>
                </nav>
            </div>
        </div>

        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Data Permit</h1>
                        <p class="text-gray-600 mt-1">Kelola perizinan kerja</p>
                    </div>
                    <a href="add.php" class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-purple-800 transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i>Buat Permit
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-purple-600 to-purple-700 text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Nomor Permit</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Judul</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Kategori</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Tipe</th>
                                    <?php if ($_SESSION['level_user'] != 'User'): ?>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Pembuat</th>
                                    <?php endif; ?>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Plant ID</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo $row['nomor_permit']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['judul_permit']; ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">
                                            <?php echo $row['kode_kategori']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['tipe_permit']; ?></td>
                                    <?php if ($_SESSION['level_user'] != 'User'): ?>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['nama_user']; ?></td>
                                    <?php endif; ?>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo $row['plant_id']; ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            <?php 
                                            echo $row['status_permit'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                 ($row['status_permit'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                 ($row['status_permit'] == 'rejected' ? 'bg-red-100 text-red-800' : 
                                                 'bg-gray-100 text-gray-800')); 
                                            ?>">
                                            <?php echo ucfirst($row['status_permit']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo date('d/m/Y', strtotime($row['tanggal_permit'])); ?></td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="detail.php?id=<?php echo $row['id']; ?>" 
                                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($row['user_id'] == $_SESSION['user_id'] || $_SESSION['level_user'] == 'Admin'): ?>
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>
                                            <?php if ($row['file_pdf']): ?>
                                            <a href="../../uploads/<?php echo $row['file_pdf']; ?>" target="_blank"
                                               class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm transition">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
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