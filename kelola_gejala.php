<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $kode_gejala = $_GET['hapus'];
    try {
        $stmt = $koneksi->prepare("DELETE FROM tb_gejala WHERE kode_gejala = ?");
        $stmt->execute([$kode_gejala]);
        echo "<script>alert('Data gejala berhasil dihapus!'); window.location.href='kelola_gejala.php';</script>";
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: Data ini sedang digunakan di tabel Aturan!'); window.location.href='kelola_gejala.php';</script>";
    }
    exit;
}

// PROSES TAMBAH & UBAH
if (isset($_POST['simpan'])) {
    $kode_gejala = $_POST['kode_gejala'];
    $nama_gejala = $_POST['nama_gejala'];
    $aksi = $_POST['aksi'];

    if ($aksi == 'tambah') {
        $cek = $koneksi->prepare("SELECT * FROM tb_gejala WHERE kode_gejala = ?");
        $cek->execute([$kode_gejala]);
        if ($cek->rowCount() > 0) {
            echo "<script>alert('Kode Gejala sudah ada! Gunakan kode lain.');</script>";
        } else {
            $stmt = $koneksi->prepare("INSERT INTO tb_gejala (kode_gejala, nama_gejala) VALUES (?, ?)");
            $stmt->execute([$kode_gejala, $nama_gejala]);
            echo "<script>alert('Data gejala berhasil ditambahkan!'); window.location.href='kelola_gejala.php';</script>";
        }
    } else if ($aksi == 'ubah') {
        $stmt = $koneksi->prepare("UPDATE tb_gejala SET nama_gejala = ? WHERE kode_gejala = ?");
        $stmt->execute([$nama_gejala, $kode_gejala]);
        echo "<script>alert('Data gejala berhasil diubah!'); window.location.href='kelola_gejala.php';</script>";
    }
}

// AMBIL DATA EDIT
$edit_data = null;
if (isset($_GET['edit'])) {
    $kode = $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM tb_gejala WHERE kode_gejala = ?");
    $stmt->execute([$kode]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// AMBIL SEMUA DATA
$query = $koneksi->query("SELECT * FROM tb_gejala ORDER BY kode_gejala ASC");
$data_gejala = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Gejala - PakarMotor</title>
    <style>
        :root {
            --nav-bg: #22d3ee; --nav-text: #0f172a; --bg-dark: #111827; --card-bg: #1f2937; 
            --text-light: #f8fafc; --text-muted: #94a3b8; --btn-grad: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
            --danger: #ef4444; --warning: #facc15;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-dark); color: var(--text-light); margin: 0; padding: 0; }
        
        .navbar { background-color: var(--nav-bg); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.4); position: sticky; top: 0; z-index: 1000; }
        .navbar h2 { margin: 0; font-size: 20px; font-weight: 900; color: var(--nav-text); letter-spacing: 1px; }
        .btn-kembali { background-color: transparent; color: var(--nav-text); border: 2px solid var(--nav-text); padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: 800; font-size: 13px; transition: 0.3s; text-transform: uppercase; }
        .btn-kembali:hover { background-color: var(--nav-text); color: var(--nav-bg); }
        
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; display: flex; gap: 25px; flex-wrap: wrap; align-items: flex-start; }
        
        .form-box, .table-box { background: var(--card-bg); padding: 30px; border-radius: 12px; box-shadow: 0 15px 30px rgba(0,0,0,0.4); border: 1px solid #334155; }
        .form-box { flex: 1; min-width: 320px; }
        .table-box { flex: 2; min-width: 550px; overflow-x: auto; }
        
        h3 { color: var(--text-light); margin-top: 0; border-bottom: 1px solid #334155; padding-bottom: 15px; text-transform: uppercase; letter-spacing: 1px; font-size: 18px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .form-group input { width: 100%; padding: 12px; background: #0f172a; color: var(--text-light); border: 1px solid #334155; border-radius: 6px; box-sizing: border-box; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: var(--nav-bg); outline: none; box-shadow: 0 0 10px rgba(34, 211, 238, 0.2); }
        
        .btn-submit { padding: 12px 20px; background: var(--btn-grad); color: #000; border: none; border-radius: 4px; cursor: pointer; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; font-size: 13px; box-shadow: 0 0 10px rgba(0, 242, 254, 0.3); }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 0 20px rgba(0, 242, 254, 0.5); }
        .btn-batal { padding: 11px 20px; background: transparent; border: 1px solid var(--danger); color: var(--danger); text-decoration: none; border-radius: 4px; font-weight: 800; text-transform: uppercase; font-size: 13px; display: inline-block; margin-left: 10px; transition: 0.3s; }
        .btn-batal:hover { background: var(--danger); color: white; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        table th, table td { border-bottom: 1px solid #334155; padding: 15px 10px; text-align: left; }
        table th { color: var(--nav-bg); font-weight: 800; text-transform: uppercase; letter-spacing: 1px; font-size: 12px; }
        table tr:hover { background-color: rgba(255,255,255,0.02); }
        
        .btn-edit { background-color: transparent; border: 1px solid var(--warning); color: var(--warning); padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 11px; font-weight: 800; text-transform: uppercase; transition: 0.3s; display: inline-block; margin-right: 5px; margin-bottom: 5px;}
        .btn-edit:hover { background-color: var(--warning); color: #000; }
        .btn-hapus { background-color: transparent; border: 1px solid var(--danger); color: var(--danger); padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 11px; font-weight: 800; text-transform: uppercase; transition: 0.3s; display: inline-block;}
        .btn-hapus:hover { background-color: var(--danger); color: white; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>KELOLA GEJALA</h2>
        <a href="admin.php" class="btn-kembali">&larr; KEMBALI</a>
    </div>

    <div class="container">
        <div class="form-box">
            <h3><?= $edit_data ? 'Ubah Gejala' : 'Tambah Gejala' ?></h3>
            <form method="POST" action="">
                <input type="hidden" name="aksi" value="<?= $edit_data ? 'ubah' : 'tambah' ?>">
                <div class="form-group">
                    <label>Kode Gejala</label>
                    <input type="text" name="kode_gejala" value="<?= $edit_data ? $edit_data['kode_gejala'] : '' ?>" <?= $edit_data ? 'readonly' : 'required' ?>>
                </div>
                <div class="form-group">
                    <label>Nama Gejala</label>
                    <input type="text" name="nama_gejala" value="<?= $edit_data ? $edit_data['nama_gejala'] : '' ?>" required>
                </div>
                <button type="submit" name="simpan" class="btn-submit">SIMPAN</button>
                <?php if($edit_data): ?>
                    <a href="kelola_gejala.php" class="btn-batal">BATAL</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-box">
            <h3>Daftar Gejala Aktif</h3>
            <table>
                <thead>
                    <tr>
                        <th width="15%">Kode</th>
                        <th width="60%">Nama Gejala</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($data_gejala) > 0): ?>
                        <?php foreach($data_gejala as $row): ?>
                            <tr>
                                <td><strong><?= $row['kode_gejala'] ?></strong></td>
                                <td><?= $row['nama_gejala'] ?></td>
                                <td>
                                    <a href="kelola_gejala.php?edit=<?= $row['kode_gejala'] ?>" class="btn-edit">EDIT</a>
                                    <a href="kelola_gejala.php?hapus=<?= $row['kode_gejala'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus gejala ini?');">HAPUS</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center;">Belum ada data gejala.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>