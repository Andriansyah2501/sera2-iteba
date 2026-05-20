<?php
date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sera2"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

if(isset($_POST['lat']) && isset($_POST['lon'])) {
    
    // Keamanan data (mencegah karakter aneh merusak database)
    $lat = $conn->real_escape_string($_POST['lat']);
    $lon = $conn->real_escape_string($_POST['lon']);
    $spd = isset($_POST['spd']) ? $conn->real_escape_string($_POST['spd']) : "0";
    $sat = isset($_POST['sat']) ? $conn->real_escape_string($_POST['sat']) : "0";
    $rssi = isset($_POST['rssi']) ? $conn->real_escape_string($_POST['rssi']) : "0";
    $tx_bat = isset($_POST['tx_bat']) ? $conn->real_escape_string($_POST['tx_bat']) : "0";
    $rx_bat = isset($_POST['rx_bat']) ? $conn->real_escape_string($_POST['rx_bat']) : "0";

    $sql = "INSERT INTO data_gps (lat, lon, spd, sat, rssi, tx_bat, rx_bat) 
            VALUES ('$lat', '$lon', '$spd', '$sat', '$rssi', '$tx_bat', '$rx_bat')";

    if ($conn->query($sql) === TRUE) {
        echo "SUKSES: Data tersimpan di database!";
        
        // Menulis juga ke log_masuk.txt sebagai riwayat cadangan lokal
        $log_text = date('Y-m-d H:i:s') . " | Lat: $lat, Lon: $lon, Spd: $spd, Sat: $sat, RSSI: $rssi, TX: $tx_bat%, RX: $rx_bat%\n";
        file_put_contents("log_masuk.txt", $log_text, FILE_APPEND);
    } else {
        echo "ERROR SQL: " . $conn->error;
    }
} else {
    echo "ERROR POST: Parameter lat/lon kosong.";
}

$conn->close();
?>