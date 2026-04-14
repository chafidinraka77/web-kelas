<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div id="loader"><div class="spinner"></div></div>
    <nav><div class="logo">VOTING</div><a href="index.php">BACK</a></nav>

    <div style="padding: 50px 8%; text-align:center;">
        <h2>VOTE KETUA KELAS</h2>
        <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap;">
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM kandidat");
            while($k = mysqli_fetch_array($q)) {
                echo "<div class='card' style='width:200px;'>
                        <img src='img/{$k['foto']}' style='width:80px; height:80px; border-radius:50%;' onerror=\"this.src='https://via.placeholder.com/80'\">
                        <h3>{$k['nama']}</h3>
                        <a href='proses_vote.php?id={$k['id']}' style='background:var(--primary); color:black; padding:8px 20px; border-radius:5px; text-decoration:none; font-weight:bold; display:block;'>VOTE</a>
                        <p>Suara: {$k['suara']}</p>
                      </div>";
            }
            ?>
        </div>
    </div>
    <a href="index.php" class="btn-back">⬅ KEMBALI</a>
    <script src="script.js"></script>
</body>
</html>