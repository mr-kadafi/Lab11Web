<?php
$pesan = "";
$error = "";

// Proses ketika form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga_jual = $_POST["harga_jual"] ?? "";
    $harga_beli = $_POST["harga_beli"] ?? "";
    $stok       = $_POST["stok"] ?? "";
    $gambar     = null;

    // Validasi data
    if (
        $nama === "" ||
        $kategori === "" ||
        $harga_jual === "" ||
        $harga_beli === "" ||
        $stok === "" ||
        !is_numeric($harga_jual) ||
        !is_numeric($harga_beli) ||
        !filter_var($stok, FILTER_VALIDATE_INT) ||
        (float) $harga_jual < 0 ||
        (float) $harga_beli < 0 ||
        (int) $stok < 0
    ) {
        $error = "Periksa kembali data yang dimasukkan.";
    } else {
        // Proses upload gambar jika tersedia
        if (
            isset($_FILES["gambar"]) &&
            $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES["gambar"];

            if ($file["error"] !== UPLOAD_ERR_OK) {
                $error = "Upload gambar gagal.";
            } elseif ($file["size"] > 2 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 2 MB.";
            } else {
                $ekstensi = strtolower(
                    pathinfo($file["name"], PATHINFO_EXTENSION)
                );

                $ekstensiDiizinkan = ["jpg", "jpeg", "png", "webp"];

                if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
                    $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
                } else {
                    $namaFile = uniqid("barang_", true) . "." . $ekstensi;
                    $folderGambar = __DIR__ . "/../../gambar/";

                    if (!is_dir($folderGambar)) {
                        mkdir($folderGambar, 0755, true);
                    }

                    if (move_uploaded_file(
                        $file["tmp_name"],
                        $folderGambar . $namaFile
                    )) {
                        $gambar = $namaFile;
                    } else {
                        $error = "Gagal menyimpan file gambar.";
                    }
                }
            }
        }

        // Simpan data ke database
        if ($error === "") {
            try {
                $db = new Database();

                $berhasil = $db->insertBarang(
                    $nama,
                    $kategori,
                    (float) $harga_jual,
                    (float) $harga_beli,
                    (int) $stok,
                    $gambar
                );

                $db->close();

                if ($berhasil) {
                    $scriptDir = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
                    $scriptDir = $scriptDir === "." ? "" : $scriptDir;
                    $redirectUrl = $scriptDir . "/index.php/barang/index";
                } else {
                    $error = "Data barang gagal ditambahkan.";
                }
            } catch (Throwable $e) {
                $error = "Terjadi kesalahan saat menyimpan data.";
            }
        }

        // Hapus file jika penyimpanan database gagal
        if ($error !== "" && $gambar !== null) {
            $pathGambar = __DIR__ . "/../../gambar/" . $gambar;

            if (file_exists($pathGambar)) {
                unlink($pathGambar);
            }
        }
    }
}

// Membuat objek Form
$form = new Form("", "Simpan Barang");

$form->addField("nama", "Nama Barang", "text", [
    "required" => true
]);

$form->addField("kategori", "Kategori", "select", [
    "choices" => [
        "" => "-- Pilih Kategori --",
        "Elektronik" => "Elektronik",
        "Komputer" => "Komputer",
        "Hand Phone" => "Hand Phone"
    ],
    "required" => true
]);

$form->addField("harga_jual", "Harga Jual", "number", [
    "required" => true
]);

$form->addField("harga_beli", "Harga Beli", "number", [
    "required" => true
]);

$form->addField("stok", "Stok", "number", [
    "required" => true
]);

$form->addField("gambar", "Gambar Barang", "file", [
    "accept" => ".jpg,.jpeg,.png,.webp"
]);
?>

<h2>Tambah Barang</h2>

<?php if ($pesan !== ""): ?>
    <p style="color: green;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php if ($error !== ""): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php
$form->displayForm("POST", "multipart/form-data");
?>

<p>
    <?php
    $scriptDir = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
    $scriptDir = $scriptDir === "." ? "" : $scriptDir;
    ?>
    <a href="<?= htmlspecialchars($scriptDir, ENT_QUOTES, 'UTF-8') ?>/index.php/barang/index" class="btn">Kembali ke Daftar Barang</a>
</p>