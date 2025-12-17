<?php
// config/database.php
date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'persys_db');

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;  
    private $conn;
    
    public function connect() {
        $this->conn = null;
        
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            
        } catch(Exception $e) {
            echo "Connection Error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
    
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Fungsi helper
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function alert($message, $type = 'success') {
    $color = $type == 'success' ? 'green' : ($type == 'error' ? 'red' : 'yellow');
    return "<div class='bg-{$color}-100 border border-{$color}-400 text-{$color}-700 px-4 py-3 rounded mb-4'>{$message}</div>";
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirect('../auth/login.php');
    }
}

function checkRole($allowed_roles = []) {
    if (!isset($_SESSION['level_user'])) {
        redirect('../auth/login.php');
    }
    
    if (!empty($allowed_roles) && !in_array($_SESSION['level_user'], $allowed_roles)) {
        redirect('../index.php');
    }
}

// Fungsi untuk generate nomor permit
function generateNomorPermit($conn) {
    $tanggal = date('Ymd'); // Format: 20250115
    $bulan_romawi = numberToRoman(date('n')); // Bulan dalam romawi
    $tahun = date('Y'); // Tahun penuh
    
    // Cari nomor urut terakhir untuk hari ini
    $query = "SELECT nomor_permit FROM permit WHERE DATE(tanggal_permit) = CURDATE() ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    $urutan = 1;
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_nomor = $row['nomor_permit'];
        // Extract nomor urut dari format: 20250115001/I/2025
        preg_match('/(\d{11})\//', $last_nomor, $matches);
        if (isset($matches[1])) {
            $last_urutan = intval(substr($matches[1], -3));
            $urutan = $last_urutan + 1;
        }
    }
    
    // Format: tanggalurutan/bulan_romawi/tahun
    // Contoh: 20250115001/I/2025
    $nomor_permit = $tanggal . str_pad($urutan, 3, '0', STR_PAD_LEFT) . '/' . $bulan_romawi . '/' . $tahun;
    
    return $nomor_permit;
}

// Fungsi konversi angka ke romawi
function numberToRoman($num) {
    $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 
                 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
    $result = '';
    
    foreach ($map as $roman => $value) {
        $matches = intval($num / $value);
        $result .= str_repeat($roman, $matches);
        $num = $num % $value;
    }
    
    return $result;
}

// Base URL
define('BASE_URL', 'http://localhost/persys/');
?>