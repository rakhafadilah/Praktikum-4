<?php
include 'koneksi.php';

$sql = "SELECT * FROM jalur_sepeda";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['nama_jalur']."</td>";
        echo "<td>".$row['lokasi']."</td>";
        echo "<td>".$row['panjang']."</td>";
        echo "</tr>";
    }
} else {
        echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}
?>