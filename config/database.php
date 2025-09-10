<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "kasir_app";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi untuk mencegah SQL injection
function anti_injection($data) {
    global $koneksi;
    $filter = mysqli_real_escape_string($koneksi, stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES))));
    return $filter;
}

// Fungsi untuk mendapatkan pengaturan
function get_pengaturan() {
    global $koneksi;
    $query = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id = 1");
    return mysqli_fetch_assoc($query);
}

// Fungsi untuk log aktivitas
function log_aktivitas($user_id, $aktivitas) {
    global $koneksi;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    $query = "INSERT INTO log_aktivitas (user_id, aktivitas, ip_address, user_agent) 
              VALUES ('$user_id', '$aktivitas', '$ip_address', '$user_agent')";
    mysqli_query($koneksi, $query);
}
?>