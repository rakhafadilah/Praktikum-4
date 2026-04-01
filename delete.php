<?php
include 'koneksi.php';

$id = $_GET['id'];

$conn->query("DELETE FROM jalur_sepeda WHERE id=$id");

header("Location: index.php");
?>