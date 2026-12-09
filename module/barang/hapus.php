<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$listUrl = ($baseUrl ?? "") . "/index.php/barang/index";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !$id || $id <= 0) {
    header("Location: " . $listUrl, true, 303);
    exit;
}

try {
    $db = new Database();
    $barang = $db->getBarangById($id);

    if (!$barang) {
        $error = "Data barang tidak ditemukan.";
    } elseif ($db->deleteBarang($id)) {
        if (!empty($barang["gambar"])) {
            $pathGambar = __DIR__ . "/../../gambar/" . basename($barang["gambar"]);
            if (is_file($pathGambar) && !unlink($pathGambar)) {
                error_log("Gagal menghapus gambar barang: " . $pathGambar);
            }
        }

        $db->close();
        header("Location: " . $listUrl, true, 303);
        exit;
    } else {
        $error = "Data barang gagal dihapus.";
    }

    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Terjadi kesalahan saat menghapus data.";
}
?>

<h2>Hapus Barang</h2>

<?php if (!empty($error)): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<a href="<?= htmlspecialchars($listUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn">
    Kembali ke Daftar Barang
</a>