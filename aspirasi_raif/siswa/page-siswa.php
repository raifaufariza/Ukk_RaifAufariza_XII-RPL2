<?php
session_start();
if(!isset($_SESSION['status_login'])) {
    header("Location: login.php");
    exit;
}
include '../db.php';
$nis = $_SESSION['nis'];

$success = '';
$error   = '';
if(isset($_POST['kirim'])) {
    $nis_post  = mysqli_real_escape_string($conn, $_POST['nis']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $lokasi    = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $ket       = mysqli_real_escape_string($conn, $_POST['ket']);

    $insert = mysqli_query($conn, "INSERT INTO tb_input_aspirasi VALUES (null,'$nis_post','$kategori','$lokasi','$ket',null)");
    if($insert) {
        $id_pelaporan = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO tb_aspirasi (id_aspirasi,id_pelaporan,status,feedback) VALUES (null,'$id_pelaporan','menunggu','')");
        $success = "Aspirasi berhasil dikirim!";
    } else {
        $error = "Gagal mengirim: " . mysqli_error($conn);
    }
}

$siswaQ = mysqli_query($conn, "SELECT * FROM tb_siswa WHERE nis='$nis'");
$siswa  = mysqli_fetch_assoc($siswaQ);

$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_input_aspirasi WHERE nis = '$nis'"))['total'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_aspirasi a JOIN tb_input_aspirasi i ON a.id_pelaporan = i.id_pelaporan WHERE a.status='menunggu' AND i.nis = '$nis'"))['total'];
$proses   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_aspirasi a JOIN tb_input_aspirasi i ON a.id_pelaporan = i.id_pelaporan WHERE a.status='proses' AND i.nis = '$nis'"))['total'];
$selesai  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_aspirasi a JOIN tb_input_aspirasi i ON a.id_pelaporan = i.id_pelaporan WHERE a.status='selesai' AND i.nis = '$nis'"))['total'];

$listQ = mysqli_query($conn, "
    SELECT i.*, s.kelas, k.kat_kategori, a.status, a.feedback
    FROM tb_input_aspirasi i
    LEFT JOIN tb_siswa s     ON i.nis          = s.nis
    LEFT JOIN tb_kategori k  ON i.id_kategori  = k.id_kategori
    LEFT JOIN tb_aspirasi a  ON i.id_pelaporan = a.id_pelaporan
    WHERE i.nis = '$nis'
    ORDER BY i.id_pelaporan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Halaman Siswa – Aspirasi Sekolah</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-siswa">

<!-- HEADER -->
<header class="siswa-header">
  <div class="siswa-header-brand">
    <span class="brand-name">Aspirasi Sekolah</span>
    <span class="brand-school">SMKN 5 Telkom</span>
  </div>
  <div class="siswa-header-right">
    <div class="siswa-user-info">
      <p class="siswa-user-name"><?php echo htmlspecialchars($siswa['nama'] ?? $nis); ?></p>
      <p class="siswa-user-sub">NIS: <?php echo htmlspecialchars($nis); ?> &middot; Kelas <?php echo htmlspecialchars($siswa['kelas'] ?? '-'); ?></p>
    </div>
    <a href="keluar.php" class="btn-logout">
      <svg style="width:0.875rem;height:0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      Logout
    </a>
  </div>
</header>

<div class="siswa-container">

  <!-- Stat Cards -->
  <div class="siswa-stats-grid">
    <div class="siswa-stat-card">
      <p class="stat-card-label">Total</p>
      <p class="stat-card-value text-white"><?php echo $total; ?></p>
      <div class="stat-card-bar bar-cyan"></div>
    </div>
    <div class="siswa-stat-card">
      <p class="stat-card-label">Menunggu</p>
      <p class="stat-card-value text-red"><?php echo $menunggu; ?></p>
      <div class="stat-card-bar bar-red"></div>
    </div>
    <div class="siswa-stat-card">
      <p class="stat-card-label">Proses</p>
      <p class="stat-card-value text-yellow"><?php echo $proses; ?></p>
      <div class="stat-card-bar bar-yellow"></div>
    </div>
    <div class="siswa-stat-card">
      <p class="stat-card-label">Selesai</p>
      <p class="stat-card-value text-green"><?php echo $selesai; ?></p>
      <div class="stat-card-bar bar-green"></div>
    </div>
  </div>

  <div class="siswa-layout">

    <!-- Form Buat Pengaduan -->
    <div>
      <div class="form-sticky-card">
        <h2>Buat Pengaduan</h2>
        <p class="form-sub">Sampaikan aspirasimu dengan jelas</p>

        <?php if($success): ?>
        <div class="alert alert-success" style="margin-bottom:1rem;">
          <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          <?php echo $success; ?>
        </div>
        <?php endif; ?>
        <?php if($error): ?>
        <div class="alert alert-error" style="margin-bottom:1rem;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="form-inner">
          <input type="hidden" name="nis" value="<?php echo htmlspecialchars($nis); ?>"/>

          <div>
            <label class="field-label">NIS</label>
            <input type="text" value="<?php echo htmlspecialchars($nis); ?>" class="field-input" style="opacity:0.6;cursor:not-allowed;" readonly/>
          </div>

          <div>
            <label class="field-label">Kategori</label>
            <select name="kategori" required class="field-input focus-cyan">
              <option value="">Pilih Kategori</option>
              <?php
              $kat = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY id_kategori ASC");
              while($r = mysqli_fetch_array($kat)): ?>
              <option value="<?php echo $r['id_kategori']; ?>"><?php echo htmlspecialchars($r['kat_kategori']); ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div>
            <label class="field-label">Lokasi</label>
            <input type="text" name="lokasi" placeholder="Contoh: Ruang kelas XII TKJ 1" required class="field-input focus-cyan"/>
          </div>

          <div>
            <label class="field-label">Keterangan</label>
            <textarea name="ket" rows="4" placeholder="Deskripsikan masalahnya..." required class="field-input focus-cyan"></textarea>
          </div>

          <button type="submit" name="kirim" class="btn btn-cyan">Kirim Pengaduan</button>
        </form>
      </div>
    </div>

    <!-- Daftar Aspirasi -->
    <div class="aspirasi-section">
      <h2>Aspirasi Saya</h2>

      <?php if(mysqli_num_rows($listQ) == 0): ?>
      <div class="empty-state">
        <p class="empty-icon">&#128205;</p>
        <p>Belum ada aspirasi yang kamu kirim.</p>
      </div>
      <?php endif; ?>

      <div class="aspirasi-list">
      <?php while($d = mysqli_fetch_assoc($listQ)):
        $st = strtolower($d['status'] ?? '');
        $badgeClass = $st=='menunggu'?'badge-menunggu':($st=='proses'?'badge-proses':($st=='selesai'?'badge-selesai':'badge-default'));
      ?>
      <div class="aspirasi-card">
        <div class="aspirasi-card-top">
          <span class="badge-kategori--cyan">
            <?php echo htmlspecialchars($d['kat_kategori'] ?? '-'); ?>
          </span>
          <span class="badge <?php echo $badgeClass; ?>">
            <?php echo htmlspecialchars($d['status'] ?? '-'); ?>
          </span>
        </div>
        <div class="aspirasi-meta" style="margin-top:0.75rem;">
          <div class="aspirasi-meta-item">
            <p>Kelas</p>
            <p><?php echo htmlspecialchars($d['kelas'] ?? '-'); ?></p>
          </div>
          <div class="aspirasi-meta-item">
            <p>Lokasi</p>
            <p><?php echo htmlspecialchars($d['lokasi']); ?></p>
          </div>
        </div>
        <div class="aspirasi-body">
          <?php echo htmlspecialchars($d['ket']); ?>
        </div>
        <div class="aspirasi-feedback aspirasi-feedback--cyan">
          <span class="feedback-label">Umpan Balik : </span>
          <span class="feedback-text"><?php echo htmlspecialchars($d['feedback'] ?: 'Belum ada umpan balik'); ?></span>
        </div>
      </div>
      <?php endwhile; ?>
      </div>
    </div>

  </div>
</div>
</body>
</html>
