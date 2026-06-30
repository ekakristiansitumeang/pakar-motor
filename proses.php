<?php
// 1. Panggil koneksi database
include 'koneksi.php';

// 2. Cek apakah user sudah mencentang gejala
if (!isset($_POST['gejala_dipilih']) || empty($_POST['gejala_dipilih'])) {
    // Jika kosong, kembalikan ke halaman form diagnosa
    echo "<script>alert('Anda belum memilih gejala apapun!'); window.location.href='diagnosa.php';</script>";
    exit;
}

// Array gejala yang dipilih user (Fakta awal)
$gejala_dipilih = $_POST['gejala_dipilih']; 

// 3. Ambil semua aturan dari database (menggunakan tabel tb_aturan)
$query_aturan = $koneksi->query("SELECT kode_rule, kode_gejala, kode_kerusakan FROM tb_aturan");
$data_aturan = $query_aturan->fetchAll(PDO::FETCH_ASSOC);

// 4. Kelompokkan aturan berdasarkan kode_rule
$rules = [];
foreach ($data_aturan as $row) {
    $rules[$row['kode_rule']]['kerusakan'] = $row['kode_kerusakan'];
    $rules[$row['kode_rule']]['gejala'][] = $row['kode_gejala'];
}

$hasil_diagnosa = null;

// ==========================================
// 5. ALGORITMA FORWARD CHAINING
// ==========================================
foreach ($rules as $kode_rule => $rule) {
    $gejala_pada_rule = $rule['gejala'];
    
    // Mengecek apakah seluruh gejala pada rule terpenuhi
    $cek_kecocokan = array_diff($gejala_pada_rule, $gejala_dipilih);
    
    if (empty($cek_kecocokan)) {
        // Jika kondisi IF terpenuhi, ambil bagian THEN
        $hasil_diagnosa = $rule['kerusakan'];
        break; 
    }
}

// 6. Ambil detail kerusakan dari database jika hasil ditemukan
$detail_kerusakan = null;
if ($hasil_diagnosa != null) {
    $stmt = $koneksi->prepare("SELECT * FROM tb_kerusakan WHERE kode_kerusakan = ?");
    $stmt->execute([$hasil_diagnosa]);
    $detail_kerusakan = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa - PakarMotor</title>
    <style>
        /* Palet Warna Khas Dokumentasi Eka */
        :root {
            --nav-bg: #22d3ee; 
            --nav-text: #0f172a; 
            --bg-dark: #111827; 
            --card-bg: #1f2937; 
            --text-light: #f8fafc; 
            --text-muted: #94a3b8; 
            --btn-grad: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
            --danger: #ef4444;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-dark); color: var(--text-light); margin: 0; padding: 0; }
        
        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 50px; background: var(--nav-bg); box-shadow: 0 4px 10px rgba(0,0,0,0.3); position: sticky; top: 0; z-index: 1000; }
        .navbar .brand { font-size: 22px; font-weight: 900; color: var(--nav-text); text-decoration: none; letter-spacing: 1px; }
        .btn-back { color: var(--nav-text); text-decoration: none; font-weight: 700; font-size: 15px; }
        .btn-back:hover { opacity: 0.7; }

        /* Layout Container */
        .container { max-width: 700px; margin: 60px auto; padding: 0 20px; }
        .result-card { background: var(--card-bg); padding: 50px; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); border: 1px solid #334155; }
        .result-card h2 { text-align: center; color: var(--text-light); margin-top: 0; margin-bottom: 30px; font-size: 26px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #334155; padding-bottom: 20px; }
        
        /* Box Hasil */
        .hasil-box { margin-top: 20px; padding: 30px; border-radius: 8px; background: #0f172a; border: 1px solid #334155; }
        .ditemukan { border-left: 5px solid var(--nav-bg); }
        .tidak-ditemukan { border-left: 5px solid var(--danger); }
        
        /* Tipografi Teks Hasil */
        .label { font-weight: 800; color: var(--nav-bg); margin-top: 25px; display: block; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .label:first-child { margin-top: 0; }
        .isi { margin-top: 10px; line-height: 1.6; color: var(--text-light); font-size: 16px; }
        .isi strong { color: #fff; font-size: 18px; }
        
        /* Tombol Kembali */
        .btn-kembali { display: block; width: 100%; text-align: center; text-decoration: none; padding: 18px; margin-top: 40px; background: var(--btn-grad); color: #000; border-radius: 4px; font-weight: 900; font-size: 16px; transition: 0.3s; text-transform: uppercase; box-shadow: 0 0 15px rgba(0, 242, 254, 0.3); box-sizing: border-box; }
        .btn-kembali:hover { transform: translateY(-2px); box-shadow: 0 0 25px rgba(0, 242, 254, 0.6); }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand">PAKAR MOTOR</a>
        <a href="diagnosa.php" class="btn-back">&larr; KEMBALI</a>
    </nav>

    <div class="container">
        <div class="result-card">
            <h2>Hasil Diagnosa Kendaraan</h2>

            <?php if ($detail_kerusakan): ?>
                <div class="hasil-box ditemukan">
                    <span class="label">Jenis Kerusakan:</span>
                    <div class="isi"><strong>[<?= $detail_kerusakan['kode_kerusakan'] ?>] - <?= $detail_kerusakan['nama_kerusakan'] ?></strong></div>

                    <span class="label">Penyebab:</span>
                    <div class="isi"><?= $detail_kerusakan['penyebab'] ?></div>

                    <span class="label">Solusi Perbaikan:</span>
                    <div class="isi"><?= $detail_kerusakan['solusi'] ?></div>
                </div>
            <?php else: ?>
                <div class="hasil-box tidak-ditemukan">
                    <span class="label" style="color: var(--danger);">Diagnosa Tidak Ditemukan</span>
                    <div class="isi">Mohon maaf, sistem tidak dapat mengidentifikasi kerusakan berdasarkan kombinasi gejala yang Anda pilih. Silakan periksa kembali kondisi motor Anda atau segera konsultasikan dengan mekanik profesional.</div>
                </div>
            <?php endif; ?>

            <a href="diagnosa.php" class="btn-kembali">KEMBALI KE HALAMAN DIAGNOSA</a>
        </div>
    </div>

</body>
</html>