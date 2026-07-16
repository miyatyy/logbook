<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// KREDENSIAL DATABASE ASLI INFINITYFREE
$host = "sql104.infinityfree.com";
$user = "if0_42375449";
$pass = "miyaty140203";
$dbname = "if0_42375449_db_logbook";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo json_encode(["error" => "Koneksi database gagal."]);
    exit();
}

// Buat tabel otomatis jika belum ada
$conn->query("CREATE TABLE IF NOT EXISTS logbook (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_nim VARCHAR(20) NOT NULL,
    tanggal DATE NOT NULL,
    kegiatan VARCHAR(255) NOT NULL,
    detail TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$method = $_SERVER['REQUEST_METHOD'];
$path_info = isset($_SERVER['PATH_INFO']) ? explode('/', trim($_SERVER['PATH_INFO'], '/')) : [];

// 1. GET DATA BY NIM
if ($method === 'GET' && count($path_info) > 0) {
    $nim = $conn->real_escape_string($path_info[0]);
    $result = $conn->query("SELECT * FROM logbook WHERE user_nim = '$nim' ORDER BY tanggal ASC");
    
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    echo json_encode($logs);
}

// 2. KONTROL UTAMA POST & UPDATE (Membaca format $_POST bawaan FormData)
elseif ($method === 'POST') {
    $user_nim = isset($_POST['user_nim']) ? $conn->real_escape_string($_POST['user_nim']) : '';
    $tanggal = isset($_POST['tanggal']) ? $conn->real_escape_string($_POST['tanggal']) : '';
    $kegiatan = isset($_POST['kegiatan']) ? $conn->real_escape_string($_POST['kegiatan']) : '';
    $detail = isset($_POST['detail']) ? $conn->real_escape_string($_POST['detail']) : '';
    
    // Jika ada ID di URL, berarti ini adalah proses EDIT (UPDATE)
    if (count($path_info) > 0) {
        $id = intval($path_info[0]);
        if (!empty($tanggal) && !empty($kegiatan) && !empty($detail)) {
            $sql = "UPDATE logbook SET tanggal = '$tanggal', kegiatan = '$kegiatan', detail = '$detail' WHERE id = $id";
            if ($conn->query($sql)) {
                $res = $conn->query("SELECT * FROM logbook WHERE id = $id");
                echo json_encode($res->fetch_assoc());
            }
        }
    } 
    // Jika tidak ada ID di URL, berarti ini proses TAMBAH DATA BARU
    else {
        if (!empty($user_nim) && !empty($tanggal) && !empty($kegiatan) && !empty($detail)) {
            $sql = "INSERT INTO logbook (user_nim, tanggal, kegiatan, detail) VALUES ('$user_nim', '$tanggal', '$kegiatan', '$detail')";
            if ($conn->query($sql)) {
                $insert_id = $conn->insert_id;
                $res = $conn->query("SELECT * FROM logbook WHERE id = $insert_id");
                echo json_encode($res->fetch_assoc());
            }
        } else {
            echo json_encode(["error" => "Input data tidak lengkap."]);
        }
    }
}

// 3. DELETE DATA (HAPUS LOG)
elseif ($method === 'DELETE' && count($path_info) > 0) {
    $id = intval($path_info[0]);
    $conn->query("DELETE FROM logbook WHERE id = $id");
    echo json_encode(["message" => "Log berhasil dihapus! ✨"]);
}

$conn->close();
?>