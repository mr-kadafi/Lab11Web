<h2>Daftar Artikel</h2>

<p>Konten daftar artikel ditampilkan di sini.</p>

<?php
$scriptDir = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
$scriptDir = rtrim($scriptDir, "/");
$scriptDir = ($scriptDir === "." || $scriptDir === "") ? "" : $scriptDir;
?>
<a href="<?= htmlspecialchars($scriptDir, ENT_QUOTES, 'UTF-8') ?>/index.php/artikel/tambah">
    Tambah Artikel
</a>