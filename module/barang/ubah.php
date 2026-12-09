<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<h2>ID barang tidak valid.</h2>";
    return;
}

$db = new Database();

$barang = $db->getBarangById($id);

if (!$barang) {
    $db->close();
    echo "<h2>Data barang tidak ditemukan.</h2>";
    return;
}

$pesan = "";
$error = "";

// Proses ketika form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga_jual = $_POST["harga_jual"] ?? "";
    $harga_beli = $_POST["harga_beli"] ?? "";
    $stok       = $_POST["stok"] ?? "";

    $gambarLama = $barang["gambar"];
    $gambarBaru = null;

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
    }

    // Proses upload gambar baru jika dipilih
    if (
        $error === "" &&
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
                    $gambarBaru = $namaFile;
                } else {
                    $error = "Gagal menyimpan gambar baru.";
                }
            }
        }
    }

    // Simpan perubahan ke database
    if ($error === "") {
        try {
            if ($gambarBaru !== null) {
                $berhasil = $db->updateBarang(
                    $id,
                    $nama,
                    $kategori,
                    (float) $harga_jual,
                    (float) $harga_beli,
                    (int) $stok,
                    $gambarBaru
                );
            } else {
                $berhasil = $db->updateBarang(
                    $id,
                    $nama,
                    $kategori,
                    (float) $harga_jual,
                    (float) $harga_beli,
                    (int) $stok
                );
            }

            if ($berhasil) {
                // Hapus gambar lama setelah data berhasil diperbarui
                if ($gambarBaru !== null && !empty($gambarLama)) {
                    $pathLama = __DIR__ . "/../../gambar/" . basename($gambarLama);

                    if (is_file($pathLama)) {
                        unlink($pathLama);
                    }
                }

                $scriptDir = rtrim(
                    str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")),
                    "/"
                );
                $scriptDir = $scriptDir === "." ? "" : $scriptDir;
                $redirectUrl = $scriptDir . "/index.php/barang/index";
            } else {
                $error = "Data barang gagal diperbarui.";
            }
        } catch (Throwable $e) {
            $error = "Terjadi kesalahan saat memperbarui data.";
        }
    }

    // Hapus gambar baru jika proses database gagal
    if ($error !== "" && $gambarBaru !== null) {
        $pathBaru = __DIR__ . "/../../gambar/" . $gambarBaru;

        if (is_file($pathBaru)) {
            unlink($pathBaru);
        }
    }
}

$db->close();

// Membuat form edit
$form = new Form("?id=" . $id, "Simpan Perubahan");

$form->addField("nama", "Nama Barang", "text", [
    "value" => $barang["nama"],
    "required" => true
]);

$form->addField("kategori", "Kategori", "select", [
    "choices" => [
        "" => "-- Pilih Kategori --",
        "Elektronik" => "Elektronik",
        "Komputer" => "Komputer",
        "Hand Phone" => "Hand Phone"
    ],
    "value" => $barang["kategori"],
    "required" => true
]);

$form->addField("harga_jual", "Harga Jual", "number", [
    "value" => $barang["harga_jual"],
    "required" => true
]);

$form->addField("harga_beli", "Harga Beli", "number", [
    "value" => $barang["harga_beli"],
    "required" => true
]);

$form->addField("stok", "Stok", "number", [
    "value" => $barang["stok"],
    "required" => true
]);

$form->addField("gambar", "Ganti Gambar Barang", "file", [
    "accept" => ".jpg,.jpeg,.png,.webp"
]);
?>

<h2>Ubah Barang</h2>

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

<?php if (!empty($barang["gambar"])): ?>
    <p>Gambar saat ini:</p>
    <?php
    $scriptDir = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
    $scriptDir = $scriptDir === "." ? "" : $scriptDir;
    ?>
    <img
        src="<?= htmlspecialchars($scriptDir, ENT_QUOTES, 'UTF-8') ?>/gambar/<?= rawurlencode(basename($barang["gambar"])) ?>"
        alt="Gambar barang"
        width="120">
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