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
    SELECT i.*, s.kelas, k.kat_kategori, a.feedback, a.status, a.id_aspirasi
    FROM tb_input_aspirasi i
    JOIN tb_siswa s      ON i.nis         = s.nis
    JOIN tb_kategori k   ON i.id_kategori = k.id_kategori
    LEFT JOIN tb_aspirasi a ON i.id_pelaporan = a.id_pelaporan
    ORDER BY i.id_pelaporan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Umpan Balik – Aspirasi Sekolah</title>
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
  <div class="page-header">
    <h1>Umpan Balik</h1>
    <p>Kelola dan balas aspirasi siswa</p>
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
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while($data = mysqli_fetch_assoc($query)): ?>
          <?php $st = strtolower($data['status'] ?? ''); ?>
          <tr>
            <td class="td-muted"><?php echo $no++; ?></td>
            <td class="td-white"><?php echo htmlspecialchars($data['nis']); ?></td>
            <td><?php echo htmlspecialchars($data['kelas'] ?? '-'); ?></td>
            <td><?php echo htmlspecialchars($data['lokasi']); ?></td>
            <td>
              <span class="badge-kategori">
                <?php echo htmlspecialchars($data['kat_kategori'] ?? '-'); ?>
              </span>
            </td>
            <td class="td-truncate"><?php echo htmlspecialchars($data['ket']); ?></td>
            <td>
              <span class="badge <?php echo $st=='menunggu'?'badge-menunggu':($st=='proses'?'badge-proses':($st=='selesai'?'badge-selesai':'badge-default')); ?>">
                <?php echo htmlspecialchars($data['status'] ?? '-'); ?>
              </span>
            </td>
            <td class="td-truncate" style="color:var(--gray-400);">
              <?php echo htmlspecialchars($data['feedback'] ?: 'Belum ada balasan'); ?>
            </td>
            <td>
              <a href="edit.php?id=<?php echo $data['id_pelaporan']; ?>" class="btn-edit">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php if(mysqli_num_rows($query) == 0): ?>
      <div class="empty-state">
        <p class="empty-icon">&#128205;</p>
        <p>Belum ada aspirasi masuk.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>
</body>
</html>
