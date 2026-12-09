
<?php

// Menghapus session pengguna.
$auth->logout();

// Mengarahkan pengguna kembali ke halaman login.
$redirectUrl = $baseUrl . "/index.php/auth/login";

?>
