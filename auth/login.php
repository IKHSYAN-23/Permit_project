<?php
// auth/login.php
session_start();
require_once '../config/database.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    redirect('../index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $password = $_POST['password'];
    
    if (empty($nama) || empty($password)) {
        $error = 'Nama dan password harus diisi!';
    } else {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE nama = ? AND status = 'on'");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['share_id'] = $user['share_id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['level_user'] = $user['level_user'];
                $_SESSION['plant_id'] = $user['plant_id'];
                $_SESSION['jabatan'] = $user['jabatan'];
                
                redirect('../index.php');
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Pengguna tidak ditemukan atau akun nonaktif!';
        }
        
        $stmt->close();
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-8 text-white">
            <div class="text-center">
                <i class="fas fa-shield-alt text-5xl mb-3"></i>
                <h1 class="text-3xl font-bold">PERSYS</h1>
                <p class="text-blue-100 mt-2">Sistem Operasi Perizinan</p>
            </div>
        </div>
        
        <div class="p-8">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user mr-2"></i>Nama Pengguna
                    </label>
                    <input type="text" name="nama" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Masukkan nama Anda">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Masukkan password">
                </div>
                
                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </button>
            </form>
            
            <!-- <div class="mt-6 text-center text-sm text-gray-600">
                <p class="mb-2">Demo Akun:</p>
                <div class="space-y-1 text-xs">
                    <p><strong>Admin:</strong> Administrator / password123</p>
                    <p><strong>User:</strong> User Demo / password123</p>
                    <p><strong>GA:</strong> GA Demo / password123</p>
                    <p><strong>ER:</strong> ER Demo / password123</p>
                </div>
            </div> -->
        </div>
    </div>
</body>
</html>