<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "UPDATE kandidat SET suara = suara + 1 WHERE id = $id");
echo "<script>alert('Terima kasih! Suara Anda telah direkam.'); window.location.href='voting.php';</script>";
?>