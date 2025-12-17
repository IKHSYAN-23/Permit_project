<?php
// modules/kategori/index.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin', 'GA']);

$db = new Database();
$conn = $db->connect();

$query = "SELECT * FROM kategori_permit ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Permit - PERSYS</title>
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
                    
                    <a href="../user/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-users w-6"></i>
                        <span>Data User</span>
                    </a>
                    
                    <a href="index.php" class="flex items-center px-4 py-3 bg-blue-50 text-blue-600 rounded-lg font-semibold">
                        <i class="fas fa-tags w-6"></i>
                        <span>Kategori Permit</span>
                    </a>
                    
                    <a href="../permit/index.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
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
                        <h1 class="text-3xl font-bold text-gray-800">Kategori Permit</h1>
                        <p class="text-gray-600 mt-1">Kelola kategori perizinan</p>
                    </div>
                    <a href="add.php" class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i>Tambah Kategori
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php while($row = $result->fetch_assoc()): ?>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-white font-bold text-lg"><?php echo $row['kode_kategori']; ?></h3>
                                    <p class="text-green-100 text-sm mt-1"><?php echo $row['nama_kategori']; ?></p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    <?php echo $row['status'] == 'aktif' ? 'bg-white bg-opacity-30 text-white' : 'bg-gray-200 text-gray-700'; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                <?php echo $row['deskripsi'] ? $row['deskripsi'] : 'Tidak ada deskripsi'; ?>
                            </p>
                            
                            <div class="flex space-x-2">
                                <a href="detail.php?id=<?php echo $row['id']; ?>" 
                                   class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center text-sm transition">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                   class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded text-center text-sm transition">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <a href="toggle_status.php?id=<?php echo $row['id']; ?>" 
                                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm transition"
                                   onclick="return confirm('Ubah status kategori ini?')">
                                    <i class="fas fa-power-off"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $db->close(); ?>