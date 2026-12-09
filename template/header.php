<?php

$isAuthPage = in_array($routeKey ?? "", [
    "auth/login",
    "auth/register"
], true);

// Menentukan judul berdasarkan modul.
$moduleTitle = match ($module ?? "") {
    "barang"  => "Barang",
    "artikel" => "Artikel",
    "profil"  => "Profil Pengguna",
    "admin"   => "Manajemen Pengguna",
    default   => "Aplikasi"
};

$headerTitle = match ($module ?? "") {
    "profil" => "Aplikasi Manajemen Data Barang",
    "admin"  => $moduleTitle,
    default  => "Aplikasi Manajemen Data " . $moduleTitle
};

$baseUrl = $baseUrl ?? "";

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $isAuthPage
            ? ($routeKey === "auth/login" ? "Login Pengguna" : "Registrasi Pengguna")
            : htmlspecialchars($moduleTitle, ENT_QUOTES, "UTF-8")
        ?>
    </title>

    <link rel="stylesheet"
        href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/assets/css/style.css">
</head>

<body class="<?= $isAuthPage ? "auth-page" : "" ?>">

    <?php if ($isAuthPage): ?>

        <main class="auth-main">

        <?php else: ?>

            <div class="container">

                <header class="header">
                    <h1>
                        <?= htmlspecialchars($headerTitle, ENT_QUOTES, "UTF-8") ?>
                    </h1>

                    <p>Praktikum Pemrograman Web</p>
                </header>

                <nav class="navbar">

                    <?php if (isset($auth) && $auth->check()): ?>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/barang/index">
                            Daftar Barang
                        </a>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/barang/tambah">
                            Tambah Barang
                        </a>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/profil/index">
                            Profil
                        </a>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/auth/logout">
                            Logout
                        </a>

                    <?php else: ?>

                        <?php if (in_array($module ?? "", ["barang", "artikel"], true)): ?>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/<?= htmlspecialchars($module) ?>/index">
                                Daftar <?= htmlspecialchars($moduleTitle) ?>
                            </a>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/<?= htmlspecialchars($module) ?>/tambah">
                                Tambah <?= htmlspecialchars($moduleTitle) ?>
                            </a>

                        <?php endif; ?>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/auth/login">
                            Login
                        </a>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/auth/register">
                            Registrasi
                        </a>

                    <?php endif; ?>

                </nav>

                <main class="main">

                <?php endif; ?>