<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Login Siswa – Aspirasi Sekolah</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-login">

  <div class="login-wrap">

    <div class="login-head">
      <span class="login-badge login-badge--siswa">&#127890; Siswa</span>
      <h1>Login Siswa</h1>
      <p>Sistem Pengaduan Sarana Sekolah</p>
    </div>

    <?php
    session_start();
    if(isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
      <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
    <?php endif; ?>

    <form action="" method="post">
      <div class="login-card">
        <div class="form-group form-group--lg">
          <label class="field-label">NIS</label>
          <input type="text" name="nis" placeholder="Masukkan NIS kamu" class="field-input focus-cyan"/>
        </div>
        <button type="submit" name="login" class="btn btn-cyan">Masuk -></button>
      </div>
    </form>

    <?php
    if(isset($_POST['login'])) {
        include '../db.php';
        $nis = mysqli_real_escape_string($conn, $_POST['nis']);
        $cek = mysqli_query($conn, "SELECT * FROM tb_siswa WHERE nis='$nis'");
        if(mysqli_num_rows($cek) > 0) {
            $d = mysqli_fetch_object($cek);
            $_SESSION['status_login'] = true;
            $_SESSION['nis'] = $d->nis;
            header("Location: page-siswa.php");
            exit;
        } else {
            $_SESSION['error'] = "NIS tidak ditemukan!";
            header("Location: login.php");
            exit;
        }
    }
    ?>

    <a href="../index.php" class="back-link back-link--siswa">
      &larr; Kembali ke Halaman Utama
    </a>

  </div>

</body>
</html>
