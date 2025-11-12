<!DOCTYPE html>
<html>
<head>
    <title>Cek Tahun Kabisat</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .result { margin-top: 20px; padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9; }
        .kabisat { color: green; font-weight: bold; }
        .bukan { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Cek Tahun Kabisat</h2>

    <form method="post" action="">
        <label for="tahun">Masukkan Tahun:</label>
        <input type="number" id="tahun" name="tahun" required>
        <button type="submit">Cek</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Ambil nilai tahun dari form
        $tahun = (int)$_POST["tahun"];

        // Logika Tahun Kabisat
        // Habis dibagi 4 TAPI tidak habis dibagi 100, ATAU habis dibagi 400
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            $status = "adalah";
            $kelas = "kabisat";
        } else {
            $status = "bukan";
            $kelas = "bukan";
        }

        // Tampilkan hasil
        echo "<div class='result'>";
        echo "Tahun **{$tahun}** <span class='{$kelas}'>{$status}</span> tahun kabisat.";
        echo "</div>";
    }
    ?>

</body>
</html>