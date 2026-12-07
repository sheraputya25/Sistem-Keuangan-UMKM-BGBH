<?php
session_start();
require __DIR__ . '/includes/db.php';
if (!empty($_SESSION["bgbh_login"])) { header("Location: dashboard.php"); exit; }

$account = db()->query('SELECT nama, password_hash, foto FROM admin_account WHERE id = 1')->fetch();

$error = ""; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) && is_string($_POST["username"]) ? $_POST["username"] : "";
    $password = isset($_POST["password"]) && is_string($_POST["password"]) ? $_POST["password"] : "";

    if ($account && $username === 'admin' && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION["bgbh_login"] = true;
        $_SESSION["bgbh_admin_name"] = $account['nama'];
        $_SESSION["bgbh_admin_photo"] = $account['foto'] ?: '';
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login Admin - BGBH</title>
    <link rel="icon" href="logo bgbh.jpeg">
    <link rel="stylesheet" href="assets/css/login.css?v=3">
</head>
<body>

<div class="lg">

    <section class="lg-hero" role="img" aria-label="BGBH Bebek Goreng Bumbu Hitam - Rasa Istimewa Setiap Hari"></section>

    <section class="lg-side">
        <form class="lg-card" method="POST" autocomplete="on">

            <img class="lg-logo" src="logo_bgbh-removebg-preview.png?v=2" alt="BGBH Bebek Goreng Bumbu Hitam">

            <h1>Login Admin</h1>
            <p class="lg-sub">Masuk ke dashboard keuangan<br>untuk mengelola data dengan aman.</p>

            <?php if ($error): ?>
                <div class="lg-err" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="lg-field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                <input type="text" name="username" required autofocus autocomplete="username" placeholder="Username" aria-label="Username">
            </div>

            <div class="lg-field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 018 0v3"/><circle cx="12" cy="15.5" r="1.2"/></svg>
                <input type="password" name="password" id="pw" required autocomplete="current-password" placeholder="Password" aria-label="Password">
                <button type="button" class="lg-eye" id="pw-eye" aria-label="Tampilkan password">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path id="pw-slash" d="M4 4l16 16" style="display:none"/></svg>
                </button>
            </div>

            <button type="submit" class="lg-btn">
                Login
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>

            <div class="lg-foot">
                BGBH - Admin Keuangan<br>
                © <?= date("Y") ?>
            </div>

        </form>
    </section>

</div>

<script>
(function () {
    var pw = document.getElementById("pw"), eye = document.getElementById("pw-eye"), slash = document.getElementById("pw-slash");
    eye.addEventListener("click", function () {
        var show = pw.type === "password";
        pw.type = show ? "text" : "password";
        slash.style.display = show ? "" : "none";
        eye.setAttribute("aria-label", show ? "Sembunyikan password" : "Tampilkan password");
    });
})();
</script>

</body>
</html>
