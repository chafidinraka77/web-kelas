<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan style agar foto seragam */
        .card img {
            width: 75px;
            height: 75px;
            border-radius: 10%; /* Membuat foto jadi bulat */
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid var(--primary, #4A90E2);
        }
        .card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div id="loader"><div class="spinner"></div></div>
    <nav><div class="logo">STRUCTURE</div><a href="index.php">BACK</a></nav>

    <div style="padding: 50px 8%;">
        <div class="card" style="max-width:500px; margin: 0 auto 40px; flex-direction:row; text-align:left; gap:20px;">
            <img src="img/walikelas.jpg" style="border-radius:15px;" onerror="this.src='https://via.placeholder.com/100?text=Guru'">
            <div>
                <h4 style="color:var(--primary); margin:0;">WALI KELAS</h4>
                <h2 style="margin:5px 0; font-size:1.2rem;">Bapak Khoirul Huda, S.Kom</h2>
                <p style="font-size:13px; opacity:0.7; margin:0;">"Membangun masa depan lewat teknologi."</p>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">
            <?php
            // Data Pengurus: Nama, Jabatan, dan Nama File Foto
            $pengurus = [
                ['jabatan' => 'KETUA', 'nama' => 'Chafidin Raka A.', 'foto' => 'ketua.jpg'],
                ['jabatan' => 'WAKIL', 'nama' => 'Fihriztra Prabu R.K.', 'foto' => 'wakil.jpg'],
                ['jabatan' => 'SEKRETARIS', 'nama' => 'Dinda Aprilia P.N.', 'foto' => 'sekretaris.jpg'],
                ['jabatan' => 'BENDAHARA 1', 'nama' => 'Zhafira Ledya K.', 'foto' => 'bendahara1.jpg'],
                ['jabatan' => 'BENDAHARA 2', 'nama' => 'Navila Dwi A.', 'foto' => 'bendahara2.jpg'],
            ];

            // Looping untuk menampilkan setiap card
            foreach ($pengurus as $p) {
                echo '
                <div class="card">
                    <img src="img/' . $p['foto'] . '" onerror="this.src=\'https://via.placeholder.com/100?text=Siswa\'">
                    <h3>' . $p['jabatan'] . '</h3>
                    <p>' . $p['nama'] . '</p>
                </div>';
            }
            ?>
        </div>
    </div>

    <a href="index.php" class="btn-back">⬅ KEMBALI</a>
    <script src="script.js"></script>
</body>
</html>