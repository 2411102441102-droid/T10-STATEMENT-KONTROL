<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan (Upah Tunggal)</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .result { margin-top: 20px; padding: 10px; border: 1px solid #ccc; background-color: #e6f7ff; }
        .total { font-size: 1.2em; color: navy; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Hitung Gaji Karyawan Honorer</h2>

    <form method="post" action="">
        <label for="jam_kerja">Jumlah Jam Kerja (Per Minggu):</label>
        <input type="number" id="jam_kerja" name="jam_kerja" min="0" required>
        <button type="submit">Hitung Gaji</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Konstanta
        $UPAH_NORMAL = 2000;
        $UPAH_LEMBUR = 3000;
        $BATAS_NORMAL = 48;

        // Ambil data
        $jam_kerja = (int)$_POST["jam_kerja"];
        $gaji_normal = 0;
        $gaji_lembur = 0;

        if ($jam_kerja > $BATAS_NORMAL) {
            // Ada lembur
            $jam_normal = $BATAS_NORMAL;
            $jam_lembur = $jam_kerja - $BATAS_NORMAL;

            $gaji_normal = $jam_normal * $UPAH_NORMAL;
            $gaji_lembur = $jam_lembur * $UPAH_LEMBUR;

        } else {
            // Tidak ada lembur
            $jam_normal = $jam_kerja;
            $jam_lembur = 0;
            $gaji_normal = $jam_normal * $UPAH_NORMAL;
        }

        $total_gaji = $gaji_normal + $gaji_lembur;

        // Tampilkan hasil
        echo "<div class='result'>";
        echo "<h3>Rincian Gaji</h3>";
        echo "* Jam Kerja Total: **{$jam_kerja} jam**<br>";
        echo "* Jam Normal: **{$jam_normal} jam** (Rp " . number_format($gaji_normal, 0, ',', '.') . ")<br>";
        echo "* Jam Lembur: **{$jam_lembur} jam** (Rp " . number_format($gaji_lembur, 0, ',', '.') . ")<br>";
        echo "<hr>";
        echo "Total Upah Diterima: <span class='total'>**Rp " . number_format($total_gaji, 0, ',', '.') . ",-**</span>";
        echo "</div>";
    }
    ?>

</body>
</html>