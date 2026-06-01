<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "Afif_dan_Yonathan_penilaian";

$koneksi = mysqli_connect($host, $username, $password);

if ($koneksi) {
    // Memilih database
    $pilih_db = mysqli_select_db($koneksi, $database);
    if ($pilih_db) {
        //echo "Database terpilih";
    }
} else {
    echo "Koneksi Gagal, di periksa lagi";
}

?>