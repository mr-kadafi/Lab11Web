<?php
// Use the application base URL when provided; otherwise use root-relative links.
$baseUrl = $baseUrl ?? '';

// Membuat objek Database
$db = new Database();

// Mengambil seluruh data barang
try {
    $dataBarang = $db->getAllBarang();
} catch (Throwable $e) {
    $dataBarang = [];
    $error = "Gagal mengambil data barang.";
}

?>

<section class="content">
    <h2>Data Barang</h2>

    <a href="<?= $baseUrl ?>/index.php/barang/tambah" class="btn btn-primary">
        Tambah Barang
    </a>

    <?php if (isset($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($dataBarang)): ?>

                <?php foreach ($dataBarang as $barang): ?>
                    <tr>
                        <td>
                            <?php if (!empty($barang['gambar'])): ?>
                                <img
                                    src="<?= $baseUrl ?>/gambar/<?= rawurlencode($barang['gambar']) ?>"
                                    alt="<?= htmlspecialchars($barang['nama'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php else: ?>
                                Tidak ada gambar
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($barang['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($barang['kategori'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            Rp<?= number_format((float) $barang['harga_jual'], 0, ',', '.') ?>
                        </td>

                        <td>
                            Rp<?= number_format((float) $barang['harga_beli'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) $barang['stok'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <a
                                href="<?= $baseUrl ?>/index.php/barang/ubah?id=<?= (int) $barang['id_barang'] ?>"
                                class="btn btn-edit">
                                Ubah
                            </a>

                            <form
                                method="POST"
                                action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php/barang/hapus?id=<?= (int) $barang['id_barang'] ?>"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')"
                                style="display: inline;">
                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="7">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<?php
$db->close();
?>