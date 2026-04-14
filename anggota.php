<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div id="loader"><div class="spinner"></div></div>
    <nav><div class="logo">MEMBERS</div><a href="index.php">BACK</a></nav>

    <div style="padding: 40px 8%; display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:20px;">
        <?php
        // 1. Buat daftar nama siswa di sini (sesuaikan dengan absen)
        $daftar_nama = [
            "01" => "Abdul Aziz",
            "02" => "Adinda Olivia",
            "03" => "Agnez Juliana Egyn S. M.",
            "04" => "Alif Tasya L.",
            "05" => "Andra Herlin F.",
            "06" => "Ardian Fahri H.",
            "07" => "Bilqis Novian P.",
            "08" => "Chafidin Raka A.",
            "09" => "Christian Bintang S.P.",
            "10" => "Dinda Aprilia P.N.",
            "11" => "Doni Marvel R.N.",
            "12" => "Evan Maulana R.",
            "13" => "Fairuz Azhar Al Baihaqi",
            "14" => "Felicia Putri U.",
            "15" => "Fihriztra Prabu R.K.",
            "16" => "Firmansyah Rosyid",
            "17" => "Hariyadi Musafa",
            "18" => "Kasyafani Ibrahim",
            "19" => "M. Reyfan Islami A.",
            "20" => "Malvino Adyaksa C.R.",
            "21" => "Mauliddan Daffa W.",
            "22" => "Mochamad Varian T.S.",
            "23" => "Mohammad Rivan E.P.",
            "24" => "Muhamad Fachri F.",
            "25" => "Muhammad Davin P.A.",
            "26" => "Muhammad Muqorrobin",
            "27" => "Muhammad Nizar Ansyori",
            "28" => "Mukhamad Feri Dwi N.",
            "29" => "Navila Dwi A.F.",
            "30" => "Nur Rachmawati",
            "31" => "Rahsajati Isaka W.D.",
            "32" => "Rehan Rifian A.",
            "33" => "Salsabila Nur H.R.",
            "34" => "Venny Anggraeni",
            "35" => "Zhafira Ledya"
        ];

        for ($i = 1; $i <= 35; $i++) {
            $absen = str_pad($i, 2, "0", STR_PAD_LEFT);
            
            // 2. Cek apakah nama ada di daftar, kalau tidak pakai nama default
            $nama_siswa = isset($daftar_nama[$absen]) ? $daftar_nama[$absen] : "Siswa Ke-$i";
            
            echo "
            <div class='card'>
                <span style='font-size:10px; color:var(--primary); font-weight:bold;'>ABSEN $absen</span>
                <img src='img/anggota/$absen.jpg' style='width:70px; height:70px; border-radius:50%; margin:10px 0; object-fit:cover;' onerror=\"this.src='https://via.placeholder.com/70'\">
                <h4 style='margin:0; font-size:14px; color:var(--text-main);'>$nama_siswa</h4>
            </div>";
        }
        ?>
    </div>

    <a href="index.php" class="btn-back">⬅ KEMBALI</a>
    <script src="script.js"></script>
</body>
</html>