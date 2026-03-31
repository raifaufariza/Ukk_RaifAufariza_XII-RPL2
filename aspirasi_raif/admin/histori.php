<?php
session_start();
if(!isset($_SESSION['admin'])) {
    $_SESSION['error'] = "Anda harus login terlebih dahulu!";
    header("Location: login.php");
    exit;
}
include '../db.php';
$admin = $_SESSION['admin'];

$query = mysqli_query($conn, "
    SELECT i.nis, s.kelas, i.lokasi, k.kat_kategori, i.ket,
           a.status, a.feedback, a.tgl_aspirasi
    FROM tb_aspirasi a
    JOIN tb_input_aspirasi i ON a.id_pelaporan = i.id_pelaporan
    JOIN tb_siswa s          ON i.nis          = s.nis
    JOIN tb_kategori k       ON i.id_kategori  = k.id_kategori
    ORDER BY a.tgl_aspirasi DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Histori – Aspirasi Sekolah</title>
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
    <a href="umpan-balik.php">Umpan Balik</a>
    <a href="histori.php" class="active">Histori</a>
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
  <div class="page-header">
    <h1>Histori Aspirasi</h1>
    <p>Riwayat seluruh aspirasi yang telah diproses</p>
  </div>

  <div class="table-wrap">
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Lokasi</th>
            <th>Kategori</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Feedback</th>
            <th>Waktu Update</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while($data = mysqli_fetch_assoc($query)):
            $st = strtolower($data['status'] ?? '');
            $badgeClass = $st=='menunggu'?'badge-menunggu':($st=='proses'?'badge-proses':($st=='selesai'?'badge-selesai':'badge-default'));
          ?>
          <tr>
            <td class="td-muted"><?php echo $no++; ?></td>
            <td class="td-white"><?php echo htmlspecialchars($data['nis']); ?></td>
            <td><?php echo htmlspecialchars($data['kelas']); ?></td>
            <td><?php echo htmlspecialchars($data['lokasi']); ?></td>
            <td>
              <span class="badge-kategori">
                <?php echo htmlspecialchars($data['kat_kategori']); ?>
              </span>
            </td>
            <td class="td-truncate"><?php echo htmlspecialchars($data['ket']); ?></td>
            <td>
              <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($data['status'] ?? '-'); ?></span>
            </td>
            <td class="td-truncate" style="color:var(--gray-400);">
              <?php echo htmlspecialchars($data['feedback'] ?: 'Belum Ada Balasan'); ?>
            </td>
            <td class="td-nowrap">
              <?php echo $data['tgl_aspirasi'] ? date('d M Y, H:i', strtotime($data['tgl_aspirasi'])) : '-'; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php if(mysqli_num_rows($query) == 0): ?>
      <div class="empty-state">
        <p class="empty-icon">&#128203;</p>
        <p>Belum ada histori aspirasi.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>
</body>
</html>
