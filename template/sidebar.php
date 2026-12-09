<?php if (isset($auth) && $auth->check()): ?>

    <nav class="sidebar">

        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/barang/index">
            Daftar Barang
        </a>

        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/barang/tambah">
            Tambah Barang
        </a>

        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/profil/index">
            Profil Pengguna
        </a>

    </nav>

<?php endif; ?>