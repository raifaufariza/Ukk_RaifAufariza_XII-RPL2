<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Aspirasi Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-login">

    <div class="login-wrap">

        <!-- Bagian atas -->
        <div class="login-head">
            <span class="login-badge login-badge--admin">&#9881;&#65039; Administrator</span>
            <h1>Login Admin</h1>
            <p>Sistem Pengaduan Sarana Sekolah</p>
        </div>

        <!-- Form Login -->
        <form action="" method="post">
        <div class="login-card">

            <div class="form-group">
                <label class="field-label">Username</label>
                <input type="text" name="username" placeholder="Masukkan username" class="field-input focus-yellow">
            </div>

            <div class="form-group form-group--lg">
                <label class="field-label">Password</label>
                <input type="password" name="password" placeholder=". . . . ." class="field-input focus-yellow">
            </div>

            <button type="submit" name="login" class="btn btn-yellow">Masuk -></button>
        </div>
        </form>

        <?php
            session_start();
                if(isset($_SESSION['error'])) { ?>
                    <div class="alert alert-error">
                        <?php
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                        ?>
                    </div>
        <?php } ?>

        <?php
            if(isset($_POST['login'])) {
                include '../db.php';
                $user = mysqli_real_escape_string($conn, $_POST['username']);
                $pass = mysqli_real_escape_string($conn, $_POST['password']);

                $cek = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username='$user' AND password='".MD5($pass)."'");
                if(mysqli_num_rows($cek) > 0) {
                    $d = mysqli_fetch_object($cek);

                    $_SESSION['admin'] = $user;
                    header("Location: dashboard.php");
                } else {
                    $_SESSION['error'] = "Username atau password salah!";
                    header("Location: login.php");
                }
            }
        ?>

        <a href="../index.php" class="back-link back-link--admin">
            &larr; Kembali ke Halaman Utama
        </a>
    </div>

</body>
</html>
