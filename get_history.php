<?php
// Wajib: Memberitahu browser bahwa ini adalah file JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
error_reporting(0); // Matikan teks error PHP agar JSON tidak rusak

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sera2";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["error" => "Koneksi ke database sera2 gagal"]);
    exit();
}

// Ambil 50 data terakhir (diurutkan maju agar data terbaru ada di paling bawah/akhir array)
$sql = "SELECT * FROM (SELECT * FROM data_gps ORDER BY id DESC LIMIT 50) sub ORDER BY id ASC";
$result = $conn->query($sql);

$data = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode(["error" => "Menunggu data pertama masuk ke database..."]);
}

$conn->close();
?>