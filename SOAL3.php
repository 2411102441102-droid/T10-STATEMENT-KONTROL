<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan (Upah Golongan)</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .result { margin-top: 20px; padding: 10px; border: 1px solid #ccc; background-color: #e6ffe6; }
        .total { font-size: 1.2em; color: darkgreen; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Hitung Gaji Karyawan Berdasarkan Golongan</h2>

    <form method="post" action="">
        <label for="jam_kerja">Jumlah Jam Kerja (Per Minggu):</label>
        <input type="number" id="jam_kerja" name="jam_kerja" min="0" required><br><br>

        <label for="golongan">Pilih Golongan Karyawan:</label>
        <select id="golongan" name="golongan" required>
            <option value="">-- Pilih Golongan --</option>
            <option value="A">A (Rp 4.000,-/jam)</option>
            <option value="B">B (Rp 5.000,-/jam)</option>
            <option value="C">C (Rp 6.000,-/jam)</option>
            <option value="D">D (Rp 7.500,-/jam)</option>
        </select>
        <button type="submit">Hitung Gaji</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Konstanta & Data Golongan
        $UPAH_LEMBUR = 3000;
        $BATAS_NORMAL = 48;
        $UPAH_NORMAL_GOLONGAN = [
            'A' => 4000,
            'B' => 5000,
            'C' => 6000,
            'D' => 7500
        ];

        // Ambil data
        $jam_kerja = (int)$_POST["jam_kerja"];
        $golongan = $_POST["golongan"];

        // Cek Golongan Valid
        if (!isset($UPAH_NORMAL_GOLONGAN[$golongan])) {
             echo "<div class='result'>**ERROR:** Golongan tidak valid.</div>";
             exit;
        }

        $UPAH_NORMAL = $UPAH_NORMAL_GOLONGAN[$golongan];
        $gaji_normal = 0;
        $gaji_lembur = 0;
        $jam_normal = 0;
        $jam_lembur = 0;

        if ($jam_kerja > $BATAS_NORMAL) {
            // Ada lembur
            $jam_normal = $BATAS_NORMAL;
            $jam_lembur = $jam_kerja - $BATAS_NORMAL;
        } else {
            // Tidak ada lembur
            $jam_normal = $jam_kerja;
            $jam_lembur = 0;
        }

        $gaji_normal = $jam_normal * $UPAH_NORMAL;
        $gaji_lembur = $jam_lembur * $UPAH_LEMBUR;
        $total_gaji = $gaji_normal + $gaji_lembur;

        // Tampilkan hasil
        echo "<div class='result'>";
        echo "<h3>Rincian Gaji (Golongan {$golongan})</h3>";
        echo "* Upah Normal per Jam: **Rp " . number_format($UPAH_NORMAL, 0, ',', '.') . ",-**<br>";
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