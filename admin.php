<?php
session_start();

// Keamanan session
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil total statistik secara dinamis dari database
try {
    $total_gejala = $koneksi->query("SELECT COUNT(*) FROM tb_gejala")->fetchColumn();
    $total_kerusakan = $koneksi->query("SELECT COUNT(*) FROM tb_kerusakan")->fetchColumn();
    $total_aturan = $koneksi->query("SELECT COUNT(*) FROM tb_aturan")->fetchColumn();
} catch (PDOException $e) {
    $total_gejala = 0;
    $total_kerusakan = 0;
    $total_aturan = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PakarMotor</title>
    <style>
        :root {
            --nav-bg: #22d3ee; 
            --nav-text: #0f172a; 
            --bg-dark: #111827; 
            --card-bg: #1f2937; 
            --text-light: #f8fafc; 
            --text-muted: #94a3b8; 
            --magenta-accent: #d946ef;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-dark); color: var(--text-light); margin: 0; padding: 0; }
        
        /* Navbar */
        .navbar { background-color: var(--nav-bg); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.4); position: sticky; top: 0; z-index: 1000; }
        .navbar h2 { margin: 0; font-size: 22px; font-weight: 900; color: var(--nav-text); letter-spacing: 1px; }
        .navbar .right-menu { display: flex; align-items: center; gap: 25px; }
        .navbar .user-info { font-weight: 600; color: var(--nav-text); font-size: 15px; }
        
        /* Tombol Logout Magenta */
        .btn-logout { background-color: transparent; color: var(--magenta-accent); border: 2px solid var(--magenta-accent); padding: 8px 20px; text-decoration: none; border-radius: 4px; font-weight: 800; font-size: 14px; transition: 0.3s; text-transform: uppercase; }
        .btn-logout:hover { background-color: var(--magenta-accent); color: white; box-shadow: 0 0 15px rgba(217, 70, 239, 0.4); }
        
        .container { max-width: 1100px; margin: 50px auto; padding: 0 20px; }
        
        /* Welcome Banner */
        .welcome-box { background: #0f172a; padding: 30px; border-radius: 12px; border-left: 6px solid var(--nav-bg); margin-bottom: 40px; border-top: 1px solid #334155; border-right: 1px solid #334155; border-bottom: 1px solid #334155; }
        .welcome-box h1 { margin: 0 0 10px 0; color: var(--text-light); font-size: 26px; text-transform: uppercase; letter-spacing: 1px; }
        .welcome-box p { margin: 0; color: var(--text-muted); font-size: 16px; line-height: 1.6; }

        /* Dashboard Cards Grid */
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .menu-card { background: var(--card-bg); border-radius: 12px; border: 1px solid #334155; overflow: hidden; display: flex; flex-direction: column; transition: 0.3s; }
        .menu-card:hover { transform: translateY(-5px); border-color: var(--nav-bg); box-shadow: 0 15px 30px rgba(0,0,0,0.5); }
        
        .card-header { padding: 25px 25px 15px 25px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; }
        .card-header h3 { margin: 0; font-size: 18px; color: var(--text-light); text-transform: uppercase; letter-spacing: 1px; }
        
        /* Angka Statistik Glow */
        .card-counter { font-size: 38px; font-weight: 900; color: transparent; -webkit-text-stroke: 1px var(--nav-bg); text-shadow: 0 0 15px rgba(34, 211, 238, 0.3); }
        
        .card-body { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .card-body p { margin: 0 0 25px 0; color: var(--text-muted); line-height: 1.6; font-size: 15px; }
        
        /* Tombol Buka Menu */
        .btn-menu { display: block; text-align: center; padding: 14px; border-radius: 4px; font-weight: 800; text-decoration: none; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; font-size: 14px; background: rgba(34, 211, 238, 0.1); color: var(--nav-bg); border: 1px solid rgba(34, 211, 238, 0.3); }
        .btn-menu:hover { background: var(--nav-bg); color: var(--nav-text); box-shadow: 0 0 15px rgba(34, 211, 238, 0.4); }
    </style>
</head>
<body>

    <nav class="navbar">
        <h2>PANEL KENDALI ADMIN</h2>
        <div class="right-menu">
            <span class="user-info">ID: <strong><?= strtoupper(htmlspecialchars($_SESSION['admin'])) ?></strong></span>
            <a href="logout.php" class="btn-logout">LOGOUT</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-box">
            <h1>Selamat Datang di Dashboard</h1>
            <p>Melalui halaman ini, Anda dapat mengelola seluruh basis pengetahuan sistem pakar pelacakan kerusakan motor secara langsung.</p>
        </div>

        <div class="menu-grid">
            
            <div class="menu-card">
                <div class="card-header">
                    <h3>Data Gejala</h3>
                    <div class="card-counter"><?= $total_gejala ?></div>
                </div>
                <div class="card-body">
                    <p>Modul untuk memperbarui, menambah, atau menghapus daftar indikasi penyimpangan fisik kendaraan.</p>
                    <a href="kelola_gejala.php" class="btn-menu">Kelola Gejala</a>
                </div>
            </div>

            <div class="menu-card">
                <div class="card-header">
                    <h3>Data Kerusakan</h3>
                    <div class="card-counter"><?= $total_kerusakan ?></div>
                </div>
                <div class="card-body">
                    <p>Modul untuk mengelola kesimpulan kerusakan, kompilasi faktor pemicu, beserta rekomendasi solusinya.</p>
                    <a href="kelola_kerusakan.php" class="btn-menu">Kelola Kerusakan</a>
                </div>
            </div>

            <div class="menu-card">
                <div class="card-header">
                    <h3>Aturan Inferensi</h3>
                    <div class="card-counter"><?= $total_aturan ?></div>
                </div>
                <div class="card-body">
                    <p>Modul untuk merelasikan kombinasi gejala ke konklusi menggunakan mesin pelacakan Forward Chaining.</p>
                    <a href="kelola_aturan.php" class="btn-menu">Kelola Aturan</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>