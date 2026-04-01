<?php
include 'koneksi.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $nama = $_POST['nama_jalur'];
    $lokasi = $_POST['lokasi'];
    $panjang = $_POST['panjang'];

    $sql = "UPDATE jalur_sepeda SET nama_jalur=?, lokasi=?, panjang=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $nama, $lokasi, $panjang, $id);

    if($stmt->execute()){
        echo "Data berhasil diupdate";
        header("Location: index.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>