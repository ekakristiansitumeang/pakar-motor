<?php
include 'koneksi.php';
$query = $koneksi->query("SELECT * FROM tb_gejala");
$data_gejala = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Diagnosis - PakarMotor</title>
    <style>
        :root {
            --nav-bg: #22d3ee; 
            --nav-text: #0f172a; 
            --bg-dark: #111827; 
            --card-bg: #1f2937; 
            --text-light: #f8fafc; 
            --text-muted: #94a3b8; 
            --btn-grad: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
        }
        
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-dark); color: var(--text-light); margin: 0; padding: 0; }
        
        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 50px; background: var(--nav-bg); box-shadow: 0 4px 10px rgba(0,0,0,0.3); position: sticky; top: 0; z-index: 1000; }
        .navbar .brand { font-size: 22px; font-weight: 900; color: var(--nav-text); text-decoration: none; letter-spacing: 1px; }
        .btn-back { color: var(--nav-text); text-decoration: none; font-weight: 700; font-size: 15px; }
        .btn-back:hover { opacity: 0.7; }

        .container { max-width: 750px; margin: 60px auto; padding: 0 20px; }
        .form-card { background: var(--card-bg); padding: 50px; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); border: 1px solid #334155; }
        .form-card h2 { text-align: center; color: var(--text-light); margin-top: 0; font-size: 28px; text-transform: uppercase; letter-spacing: 1px; }
        .instruksi { text-align: center; margin-bottom: 40px; color: var(--text-muted); font-size: 16px; }
        
        /* Kotak Checkbox ala Dark Mode */
        .gejala-item { margin-bottom: 15px; padding: 16px 20px; background: #0f172a; border-radius: 8px; border-left: 4px solid var(--nav-bg); display: flex; align-items: center; transition: 0.2s; border-right: 1px solid #334155; border-top: 1px solid #334155; border-bottom: 1px solid #334155; }
        .gejala-item:hover { background: #1e293b; border-color: var(--nav-bg); }
        .gejala-item input[type="checkbox"] { margin-right: 18px; transform: scale(1.4); cursor: pointer; accent-color: var(--nav-bg); }
        .gejala-item label { cursor: pointer; display: inline-block; width: 100%; font-weight: 500; font-size: 16px; color: var(--text-light); }
        
        /* Tombol Proses */
        .btn-submit { display: block; width: 100%; padding: 18px; margin-top: 40px; background: var(--btn-grad); color: #000; border: none; border-radius: 4px; font-size: 18px; font-weight: 900; cursor: pointer; transition: 0.3s; text-transform: uppercase; box-shadow: 0 0 15px rgba(0, 242, 254, 0.3); }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 0 25px rgba(0, 242, 254, 0.6); }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand">PAKAR MOTOR</a>
        <a href="index.php" class="btn-back">&larr; KEMBALI</a>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2>Form Diagnosa Gejala</h2>
            <p class="instruksi">Centang gejala-gejala yang sedang dialami oleh kendaraan Anda saat ini:</p>
            
            <form action="proses.php" method="POST">
                <?php foreach($data_gejala as $gejala): ?>
                    <div class="gejala-item">
                        <input type="checkbox" name="gejala_dipilih[]" value="<?= $gejala['kode_gejala'] ?>" id="<?= $gejala['kode_gejala'] ?>">
                        <label for="<?= $gejala['kode_gejala'] ?>">
                            [<?= $gejala['kode_gejala'] ?>] - <?= $gejala['nama_gejala'] ?>
                        </label>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn-submit">PROSES DIAGNOSIS</button>
            </form>
        </div>
    </div>

</body>
</html>