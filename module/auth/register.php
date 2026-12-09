<?php

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || $email === "" || $password === "" || $konfirmasi === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sesuai.";
    } else {
        try {
            if ($auth->register($nama, $email, $password)) {
                $_SESSION["success"] = "Registrasi berhasil. Silakan login.";
                $redirectUrl = $baseUrl . "/index.php/auth/login";
            } else {
                $error = "Email sudah terdaftar.";
            }
        } catch (mysqli_sql_exception $e) {
            $error = "Email sudah terdaftar atau registrasi gagal.";
        }
    }
}
?>

<div class="auth-container">

    <div class="auth-heading">
        <h2>Buat Akun</h2>
        <p>Silakan lengkapi formulir untuk mendaftar.</p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="auth-message error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
        action="<?= htmlspecialchars($baseUrl . '/index.php/auth/register') ?>"
        class="auth-form">

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input
                type="text"
                id="nama"
                name="nama"
                placeholder="Masukkan nama lengkap"
                value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                required
                autocomplete="name">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required
                autocomplete="email">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
                autocomplete="new-password">
        </div>

        <div class="form-group">
            <label for="konfirmasi">Konfirmasi Password</label>
            <input
                type="password"
                id="konfirmasi"
                name="konfirmasi"
                placeholder="Ulangi password"
                required
                autocomplete="new-password">
        </div>

        <button type="submit" class="auth-button">
            Daftar
        </button>

    </form>

    <p class="auth-switch">
        Sudah memiliki akun?
        <a href="<?= htmlspecialchars($baseUrl . '/index.php/auth/login') ?>">
            Login sekarang
        </a>
    </p>

</div>