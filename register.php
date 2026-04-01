<?php
include 'koneksi.php';

if(isset($_POST['signup'])){
    $username = $_POST['username'];
    $email = $_POST['email'];

    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $password);
    
    $stmt->execute();
    echo "Registrasi berhasil!";
}
?>