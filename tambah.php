<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_jalur'];
    $lokasi = $_POST['lokasi'];
    $panjang = $_POST['panjang'];

    $sql = "INSERT INTO jalur_sepeda (nama_jalur, lokasi, panjang) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nama, $lokasi, $panjang);
    $stmt->execute();

    header("Location: index.php");
}
?>