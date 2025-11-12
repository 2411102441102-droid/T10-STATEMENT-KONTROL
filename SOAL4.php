<!DOCTYPE html>
<html>
<head>
    <title>Jumlah Hari Dalam Bulan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .result { margin-top: 20px; padding: 15px; border: 2px solid #0056b3; background-color: #f0f8ff; border-radius: 5px; }
        .bulan-info { font-size: 1.3em; color: #0056b3; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Jumlah Hari Dalam Bulan Saat Ini</h2>

    <?php
    // Ambil bulan saat ini (angka 1-12)
    $bulan_angka = (int)date('n');
    // Ambil nama bulan saat ini
    $bulan_nama = date('F');
    // Ambil tahun saat ini
    $tahun = (int)date('Y');
    $jumlah_hari = 0;

    // Cek Tahun Kabisat
    $is_kabisat = (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0));

    // Logika menggunakan SWITCH
    switch ($bulan_angka) {
        case 1: // Januari
        case 3: // Maret
        case 5: // Mei
        case 7: // Juli
        case 8: // Agustus
        case 10: // Oktober
        case 12: // Desember
            $jumlah_hari = 31;
            break;
        case 4: // April
        case 6: // Juni
        case 9: // September
        case 11: // November
            $jumlah_hari = 30;
            break;
        case 2: // Februari
            // Tentukan 28 atau 29 hari berdasarkan status kabisat
            $jumlah_hari = $is_kabisat ? 29 : 28;
            break;
        default:
            $jumlah_hari = "Tidak dapat ditentukan";
            break;
    }

    // Tampilkan hasil
    echo "<div class='result'>";
    echo "Saat ini adalah bulan: <span class='bulan-info'>**{$bulan_nama} {$tahun}**</span><br>";

    // Tambahkan keterangan kabisat jika bulan Februari
    if ($bulan_angka == 2) {
        $kabisat_status = $is_kabisat ? "Tahun **Kabisat** (29 hari)" : "Bukan Tahun Kabisat (28 hari)";
        echo "* Status Tahun: {$kabisat_status}<br>";
    }

    echo "Jumlah hari dalam bulan ini adalah: <span class='bulan-info'>**{$jumlah_hari} hari**</span>";
    echo "</div>";
    ?>

</body>
</html>