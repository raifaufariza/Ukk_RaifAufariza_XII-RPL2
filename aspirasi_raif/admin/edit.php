<?php
session_start();
if(!isset($_SESSION['admin'])) {
    $_SESSION['error'] = "Anda harus login terlebih dahulu!";
    header("Location: login.php");
    exit;
}
include '../db.php';

if(!isset($_GET['id'])) die("ID tidak ditemukan");
$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn, "
    SELECT i.*, s.kelas, k.kat_kategori, a.status, a.feedback
    FROM tb_input_aspirasi i
    JOIN tb_siswa s      ON i.nis          = s.nis
    JOIN tb_kategori k   ON i.id_kategori  = k.id_kategori
    LEFT JOIN tb_aspirasi a ON i.id_pelaporan = a.id_pelaporan
    WHERE i.id_pelaporan = '$id'
");
$data = mysqli_fetch_assoc($query);
if(!$data) die("Data tidak ditemukan");

$success = '';
$error   = '';

if(isset($_POST['submit'])) {
    $status    = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback  = mysqli_real_escape_string($conn, $_POST['feedback']);
    $id_lap    = mysqli_real_escape_string($conn, $_POST['id_pelaporan']);

    $update = mysqli_query($conn, "UPDATE tb_aspirasi SET status='$status', feedback='$feedback', tgl_aspirasi=NOW() WHERE id_pelaporan='$id_lap'");
    if($update) {
        $success = "Data berhasil diperbarui!";
        $query = mysqli_query($conn, "SELECT i.*, s.kelas, k.kat_kategori, a.status, a.feedback FROM tb_input_aspirasi i JOIN tb_siswa s ON i.nis=s.nis JOIN tb_kategori k ON i.id_kategori=k.id_kategori LEFT JOIN tb_aspirasi a ON i.id_pelaporan=a.id_pelaporan WHERE i.id_pelaporan='$id_lap'");
        $data = mysqli_fetch_assoc($query);
    } else {
        $error = mysqli_error($conn);
    }
}

$admin = $_SESSION['admin'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Edit Aspirasi – Aspirasi Sekolah</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-admin">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <span class="sidebar-brand-label">&#9881;&#65039; Administrator</span>
    <h2>Aspirasi Sekolah</h2>
    <p>SMKN 5 Telkom Banda Aceh</p>
  </div>

  <nav class="sidebar-nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="umpan-balik.php" class="active">Umpan Balik</a>
    <a href="histori.php">Histori</a>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?php echo strtoupper(substr($admin,0,1)); ?></div>
      <div>
        <p class="sidebar-user-name"><?php echo htmlspecialchars($admin); ?></p>
        <p class="sidebar-user-role">Administrator</p>
      </div>
    </div>
    <a href="keluar.php" class="btn-logout">Logout</a>
  </div>
</aside>

<!-- MAIN -->
<main class="main-content">
  <div class="edit-header">
    <a href="umpan-balik.php" class="edit-back">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <div>
      <h1>Edit Aspirasi</h1>
      <p style="color:var(--gray-500);font-size:0.875rem;margin-top:0.25rem;">
        ID Pelaporan: <span class="edit-id">#<?php echo $data['id_pelaporan']; ?></span>
      </p>
    </div>
  </div>

  <?php if($success): ?>
  <div class="alert alert-success" style="margin-bottom:1.5rem;">
    <svg style="width:1rem;height:1rem;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    <?php echo $success; ?>
  </div>
  <?php endif; ?>
  <?php if($error): ?>
  <div class="alert alert-error" style="margin-bottom:1.5rem;"><?php echo $error; ?></div>
  <?php endif; ?>

  <div class="two-col">

    <!-- Info Aspirasi (read-only) -->
    <div class="info-card">
      <h3>Informasi Aspirasi</h3>
      <div class="field-stack">
        <div>
          <label class="field-label">NIS Siswa :</label>
          <input type="text" value="<?php echo htmlspecialchars($data['nis']); ?>" class="field-value" readonly/>
        </div>
        <div>
          <label class="field-label">Kelas :</label>
          <input type="text" value="<?php echo htmlspecialchars($data['kelas'] ?? '-'); ?>" class="field-value" readonly/>
        </div>
        <div>
          <label class="field-label">Kategori :</label>
          <input type="text" value="<?php echo htmlspecialchars($data['kat_kategori'] ?? '-'); ?>" class="field-value" readonly/>
        </div>
        <div>
          <label class="field-label">Lokasi :</label>
          <input type="text" value="<?php echo htmlspecialchars($data['lokasi']); ?>" class="field-value" readonly/>
        </div>
        <div>
          <label class="field-label">Keterangan :</label>
          <textarea class="field-value" rows="5" readonly><?php echo htmlspecialchars($data['ket']); ?></textarea>
        </div>
      </div>
    </div>

    <!-- Form Balas -->
    <div class="form-card">
      <h3>Berikan Respons</h3>
      <form method="POST">
        <input type="hidden" name="id_pelaporan" value="<?php echo $data['id_pelaporan']; ?>"/>
        <div class="field-stack">
          <div>
            <label class="field-label">Status :</label>
            <select name="status" class="field-input focus-yellow">
              <option value="Menunggu" <?php if($data['status']=='Menunggu') echo 'selected';?>>Menunggu</option>
              <option value="Proses"   <?php if($data['status']=='Proses')   echo 'selected';?>>Proses</option>
              <option value="Selesai"  <?php if($data['status']=='Selesai')  echo 'selected';?>>Selesai</option>
            </select>
          </div>
          <div>
            <label class="field-label">Umpan Balik :</label>
            <textarea name="feedback" rows="5" placeholder="Tuliskan umpan balik untuk siswa..." class="field-input focus-yellow"><?php echo htmlspecialchars($data['feedback'] ?? ''); ?></textarea>
          </div>
          <button type="submit" name="submit" class="btn btn-yellow">Simpan Perubahan</button>
          <a href="umpan-balik.php" class="btn btn-gray" style="display:block;text-align:center;">Batal</a>
        </div>
      </form>
    </div>

  </div>
</main>
</body>
</html>
