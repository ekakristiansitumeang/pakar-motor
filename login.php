<?php
session_start();
include 'koneksi.php';

// Jika admin sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek kecocokan di database (Tabel tb_admin)
    $stmt = $koneksi->prepare("SELECT * FROM tb_admin WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $_SESSION['admin'] = $admin['username'];
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PakarMotor</title>
    <style>
        :root {
            --nav-bg: #22d3ee; 
            --nav-text: #0f172a; 
            --bg-dark: #111827; 
            --card-bg: #1f2937; 
            --text-light: #f8fafc; 
            --btn-grad: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
            --danger: #ef4444;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-dark); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; color: var(--text-light); }
        
        .login-container { background: var(--card-bg); padding: 50px 40px; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,0.5); width: 100%; max-width: 380px; border: 1px solid #334155; }
        
        .login-container h2 { text-align: center; color: var(--text-light); margin-top: 0; margin-bottom: 30px; font-size: 26px; text-transform: uppercase; letter-spacing: 2px; }
        .login-container h2 span { color: var(--nav-bg); }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #94a3b8; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .form-group input { width: 100%; padding: 14px; background: #0f172a; color: var(--text-light); border: 1px solid #334155; border-radius: 6px; box-sizing: border-box; font-size: 15px; transition: 0.3s; }
        .form-group input:focus { border-color: var(--nav-bg); outline: none; box-shadow: 0 0 10px rgba(34, 211, 238, 0.2); }
        
        .btn-login { width: 100%; padding: 16px; background: var(--btn-grad); color: #000; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: 900; margin-top: 20px; transition: 0.3s; text-transform: uppercase; box-shadow: 0 0 15px rgba(0, 242, 254, 0.3); letter-spacing: 1px; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 0 25px rgba(0, 242, 254, 0.6); }
        
        .error-msg { color: #fff; text-align: center; margin-bottom: 20px; font-weight: bold; background-color: var(--danger); padding: 12px; border-radius: 6px; font-size: 14px; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); }
        
        .back-link { display: block; text-align: center; margin-top: 25px; color: #94a3b8; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .back-link:hover { color: var(--nav-bg); }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>LOGIN <span>ADMIN</span></h2>
        
        <?php if($error != ''): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-login">MASUK SISTEM</button>
        </form>
        
        <a href="index.php" class="back-link">&larr; Kembali ke Halaman Utama</a>
    </div>

</body>
</html>