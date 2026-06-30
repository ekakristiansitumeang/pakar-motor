<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PakarMotor - Sistem Diagnosa Kendaraan</title>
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
            --magenta-accent: #d946ef; 
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-dark); color: var(--text-light); margin: 0; padding: 0; line-height: 1.6; scroll-behavior: smooth; }
        
        /* Navbar Cyan */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 50px; background: var(--nav-bg); position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        .navbar .brand { font-size: 22px; font-weight: 900; color: var(--nav-text); text-decoration: none; display: flex; align-items: center; gap: 8px; letter-spacing: 1px; }
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .nav-links a.link-text { color: var(--nav-text); text-decoration: none; font-size: 15px; font-weight: 600; transition: 0.3s; }
        .nav-links a.link-text:hover { opacity: 0.7; }
        
        /* Tombol ala "MESSAGE" */
        .btn-outline { border: 2px solid var(--magenta-accent); color: var(--magenta-accent); padding: 8px 20px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; background: transparent; }
        .btn-outline:hover { background: var(--magenta-accent); color: white; }

        /* HERO SECTION (Diperbarui ala SMedChecker) */
        .hero { text-align: center; padding: 100px 20px; color: var(--text-light); display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 70vh; }
        
        /* Badge Kecil di Atas */
        .badge-hero { display: inline-block; padding: 6px 18px; border-radius: 50px; background: rgba(34, 211, 238, 0.1); border: 1px solid rgba(34, 211, 238, 0.3); color: var(--nav-bg); font-size: 12px; font-weight: 800; letter-spacing: 1px; margin-bottom: 25px; text-transform: uppercase; box-shadow: 0 0 10px rgba(34, 211, 238, 0.1); }
        
        /* Tipografi Judul dengan Gradasi */
        .hero h1 { font-size: 4.5rem; margin: 0 0 10px 0; font-weight: 900; letter-spacing: 1px; }
        .gradient-text { background: var(--btn-grad); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        /* Sub-judul & Paragraf */
        .hero h3 { font-size: 1.5rem; color: var(--text-light); font-weight: 500; margin: 0 0 20px 0; }
        .hero p { max-width: 650px; margin: 0 auto 40px auto; font-size: 1.1rem; color: var(--text-muted); line-height: 1.8; }
        
        /* Tombol Sejajar */
        .hero-buttons { display: flex; gap: 20px; justify-content: center; align-items: center; }
        
        .btn-primary { display: flex; align-items: center; gap: 10px; background: var(--btn-grad); color: #000; padding: 15px 35px; border-radius: 6px; text-decoration: none; font-weight: 900; font-size: 16px; transition: 0.3s; box-shadow: 0 0 15px rgba(0, 242, 254, 0.4); text-transform: uppercase; }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 0 25px rgba(0, 242, 254, 0.6); }
        
        .btn-secondary { display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: var(--text-light); padding: 15px 35px; border-radius: 6px; text-decoration: none; font-weight: 900; font-size: 16px; transition: 0.3s; text-transform: uppercase; }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); border-color: var(--nav-bg); color: var(--nav-bg); transform: translateY(-3px); }

        /* Section: Tentang & Panduan */
        .section-wrapper { background-color: var(--bg-dark); padding: 80px 0; border-top: 1px solid #1f2937; }
        .section-title { text-align: center; margin: 0 0 50px 0; }
        .section-title span { background: rgba(34, 211, 238, 0.1); color: var(--nav-bg); padding: 6px 16px; border-radius: 4px; font-size: 12px; font-weight: 900; letter-spacing: 2px; text-transform: uppercase; border: 1px solid rgba(34, 211, 238, 0.3); }
        .section-title h2 { font-size: 2.5rem; margin: 20px 0 0 0; color: var(--text-light); font-weight: 800; }
        
        .grid-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .card { background: var(--card-bg); padding: 40px 30px; border-radius: 12px; text-align: center; border: 1px solid #334155; transition: 0.3s; }
        .card:hover { transform: translateY(-5px); border-color: var(--nav-bg); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        .icon-box { width: 60px; height: 60px; background: rgba(34, 211, 238, 0.1); color: var(--nav-bg); font-size: 24px; display: flex; justify-content: center; align-items: center; border-radius: 12px; margin: 0 auto 20px auto; border: 1px solid rgba(34, 211, 238, 0.3); }
        .step-number { width: 40px; height: 40px; background: var(--nav-bg); color: var(--nav-text); font-size: 18px; font-weight: 900; display: flex; justify-content: center; align-items: center; border-radius: 50%; margin: -60px auto 30px auto; border: 4px solid var(--card-bg); }
        
        .card h3 { margin: 0 0 15px 0; font-size: 1.3rem; color: var(--text-light); }
        .card p { color: var(--text-muted); margin: 0; font-size: 15px; }

        /* Section: CTA Banner */
        .cta-section { max-width: 1000px; margin: 80px auto; padding: 0 20px; }
        .cta-box { background: var(--card-bg); border-radius: 16px; padding: 60px 40px; text-align: center; border: 1px solid var(--nav-bg); box-shadow: 0 0 30px rgba(34, 211, 238, 0.1); }
        .cta-box h2 { font-size: 2.2rem; margin: 0 0 15px 0; text-transform: uppercase; }
        .cta-box p { max-width: 600px; margin: 0 auto 30px auto; color: var(--text-muted); font-size: 1.1rem; }

        footer { text-align: center; padding: 30px; color: #475569; font-size: 14px; background: #0f172a; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand">PAKAR MOTOR</a>
        <div class="nav-links">
            <a href="#tentang" class="link-text">Tentang</a>
            <a href="#panduan" class="link-text">Panduan</a>
            <a href="login.php" class="btn-outline">LOGIN ADMIN</a>
        </div>
    </nav>

    <header class="hero">
        <div class="badge-hero">🧠 Sistem Pakar Berbasis AI</div>
        
        <h1>PAKAR<span class="gradient-text">MOTOR</span></h1>
        <h3>Sistem Pakar Diagnosa Kerusakan Motor</h3>
        
        <p>Ketahui penyebab kerusakan kendaraan Anda dalam hitungan menit. Menggunakan metode <strong>Forward Chaining</strong> untuk mendeteksi jenis kerusakan secara runtut, logis, dan akurat berdasarkan pengetahuan mekanik profesional.</p>
        
        <div class="hero-buttons">
            <a href="diagnosa.php" class="btn-primary">🔍 MULAI DIAGNOSIS</a>
            <a href="#tentang" class="btn-secondary">ℹ️ PELAJARI</a>
        </div>
    </header>

    <div class="section-wrapper" id="tentang">
        <div class="section-title">
            <span>TENTANG APLIKASI</span>
            <h2>Apa Itu PakarMotor?</h2>
        </div>
        <div class="grid-cards">
            <div class="card">
                <div class="icon-box">🔍</div>
                <h3>Deteksi Dini</h3>
                <p>Mendeteksi kerusakan motor sejak dini melalui gejala-gejala fisik dan performa yang terstandarisasi.</p>
            </div>
            <div class="card">
                <div class="icon-box">⚙️</div>
                <h3>Forward Chaining</h3>
                <p>Metode penalaran logis berbasis fakta untuk menghasilkan konklusi kerusakan yang runut dan akurat.</p>
            </div>
            <div class="card">
                <div class="icon-box">💡</div>
                <h3>Solusi & Saran</h3>
                <p>Memberikan rekomendasi perbaikan presisi sebagai panduan awal sebelum penanganan bengkel.</p>
            </div>
        </div>
    </div>

    <div class="section-wrapper" id="panduan" style="background-color: #0f172a;">
        <div class="section-title">
            <span>PANDUAN</span>
            <h2>Cara Menggunakan</h2>
        </div>
        <div class="grid-cards">
            <div class="card" style="margin-top: 20px;">
                <div class="step-number">1</div>
                <h3>Pilih Gejala</h3>
                <p>Pilih kondisi atau gejala yang sedang dialami kendaraan Anda dari daftar opsi yang tersedia.</p>
            </div>
            <div class="card" style="margin-top: 20px;">
                <div class="step-number">2</div>
                <h3>Proses Diagnosis</h3>
                <p>Sistem kecerdasan buatan akan memproses input Anda menggunakan aturan pelacakan maju.</p>
            </div>
            <div class="card" style="margin-top: 20px;">
                <div class="step-number">3</div>
                <h3>Lihat Hasil</h3>
                <p>Dapatkan lembar hasil diagnosis akhir beserta rincian penyebab dan rekomendasi solusinya.</p>
            </div>
        </div>
    </div>

    <div class="section-wrapper">
        <div class="cta-section">
            <div class="cta-box">
                <h2>Siap Melakukan Diagnosis?</h2>
                <p>Hanya butuh beberapa menit. Jawab pertanyaan dengan akurat untuk mendeteksi tingkat kesehatan kendaraan Anda.</p>
                <a href="diagnosa.php" class="btn-primary">MULAI SEKARANG</a>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2026 Kelompok 8 - D4 Teknik Informatika Universitas Airlangga
    </footer>

</body>
</html>