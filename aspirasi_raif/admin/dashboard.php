<?php
session_start();
if(!isset($_SESSION['admin'])) {
    $_SESSION['error'] = "Anda harus login terlebih dahulu!";
    header("Location: login.php");
    exit;
}
include '../db.php';

$admin = $_SESSION['admin'];

// Statistik
$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_input_aspirasi"))['total'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_aspirasi WHERE status='menunggu'"))['total'];
$proses   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_aspirasi WHERE status='proses'"))['total'];
$selesai  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_aspirasi WHERE status='selesai'"))['total'];

// Filter
$search   = $_GET['search']   ?? '';
$status   = $_GET['status']   ?? '';
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir= $_GET['tgl_akhir']?? '';

$sql = "
SELECT i.*, s.kelas, k.kat_kategori, a.status, a.feedback, a.tgl_aspirasi
FROM tb_input_aspirasi i
LEFT JOIN tb_siswa s        ON i.nis        = s.nis
LEFT JOIN tb_kategori k     ON i.id_kategori= k.id_kategori
LEFT JOIN tb_aspirasi a     ON i.id_pelaporan = a.id_pelaporan
WHERE 1=1
";
if($search)    $sql .= " AND (i.nis LIKE '%$search%' OR i.lokasi LIKE '%$search%' OR i.ket LIKE '%$search%')";
if($status)    $sql .= " AND a.status = '$status'";
if($tgl_awal && $tgl_akhir) $sql .= " AND DATE(i.tgl_input) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
$sql .= " ORDER BY i.id_pelaporan DESC";
$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Dashboard Admin – Aspirasi Sekolah</title>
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
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="umpan-balik.php">Umpan Balik</a>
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

  <!-- Header -->
  <div class="page-header">
    <h1>Dashboard</h1>
    <p>Selamat datang kembali, <span class="accent"><?php echo htmlspecialchars($admin); ?></span></p>
  </div>

  <!-- Stat Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <p class="stat-card-label">Total Aspirasi</p>
      <p class="stat-card-value text-white"><?php echo $total; ?></p>
      <div class="stat-card-bar bar-blue"></div>
    </div>
    <div class="stat-card">
      <p class="stat-card-label">Menunggu</p>
      <p class="stat-card-value text-red"><?php echo $menunggu; ?></p>
      <div class="stat-card-bar bar-red"></div>
    </div>
    <div class="stat-card">
      <p class="stat-card-label">Proses</p>
      <p class="stat-card-value text-yellow"><?php echo $proses; ?></p>
      <div class="stat-card-bar bar-yellow"></div>
    </div>
    <div class="stat-card">
      <p class="stat-card-label">Selesai</p>
      <p class="stat-card-value text-green"><?php echo $selesai; ?></p>
      <div class="stat-card-bar bar-green"></div>
    </div>
  </div>

  <!-- Filter -->
  <div class="filter-bar">
    <form method="GET" class="filter-form">
      <div class="filter-group">
        <label>Cari</label>
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="NIS / lokasi / keterangan..."/>
      </div>
      <div class="filter-group">
        <label>Status</label>
        <select name="status">
          <option value="">Semua Status</option>
          <option value="menunggu" <?php if($status=='menunggu') echo 'selected';?>>Menunggu</option>
          <option value="proses"   <?php if($status=='proses')   echo 'selected';?>>Proses</option>
          <option value="selesai"  <?php if($status=='selesai')  echo 'selected';?>>Selesai</option>
        </select>
      </div>
      <div class="filter-group">
        <label>Tanggal Awal</label>
        <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>"/>
      </div>
      <div class="filter-group">
        <label>Tanggal Akhir</label>
        <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>"/>
      </div>
      <button type="submit" class="btn-filter">Filter</button>
      <a href="dashboard.php" class="btn-reset">Reset</a>
    </form>
  </div>

  <!-- List Aspirasi -->
  <div class="aspirasi-list">
    <?php if(mysqli_num_rows($query) == 0): ?>
      <div class="empty-state">
        <p class="empty-icon">&#128205;</p>
        <p>Tidak ada data ditemukan.</p>
      </div>
    <?php endif; ?>

    <?php while($data = mysqli_fetch_assoc($query)): ?>
    <div class="aspirasi-card">
      <div class="aspirasi-card-top">
        <div class="aspirasi-card-top-left">
          <span class="badge-kategori">
            <?php echo htmlspecialchars($data['kat_kategori'] ?? '-'); ?>
          </span>
          <span class="aspirasi-date">
            <?php echo $data['tgl_input'] ? date('d M Y, H:i', strtotime($data['tgl_input'])) : '-'; ?>
          </span>
        </div>
        <?php
          $st = strtolower($data['status'] ?? '');
          $badgeClass = $st == 'menunggu' ? 'badge-menunggu' : ($st == 'proses' ? 'badge-proses' : ($st == 'selesai' ? 'badge-selesai' : 'badge-default'));
        ?>
        <span class="badge <?php echo $badgeClass; ?>">
          <?php echo htmlspecialchars($data['status'] ?? 'Belum Ada'); ?>
        </span>
      </div>
      <div class="aspirasi-meta">
        <div class="aspirasi-meta-item">
          <p>NIS</p>
          <p><?php echo htmlspecialchars($data['nis']); ?></p>
        </div>
        <div class="aspirasi-meta-item">
          <p>Kelas</p>
          <p><?php echo htmlspecialchars($data['kelas'] ?? '-'); ?></p>
        </div>
        <div class="aspirasi-meta-item">
          <p>Lokasi</p>
          <p><?php echo htmlspecialchars($data['lokasi']); ?></p>
        </div>
      </div>
      <div class="aspirasi-body">
        <?php echo htmlspecialchars($data['ket']); ?>
      </div>
      <div class="aspirasi-feedback">
        <span class="feedback-label">Umpan Balik : </span>
        <span class="feedback-text"><?php echo htmlspecialchars($data['feedback'] ?: 'Belum ada feedback'); ?></span>
      </div>
    </div>
    <?php endwhile; ?>
  </div>

</main>
</body>
</html>
