<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );

            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    // Menjalankan query SQL umum
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // =====================================
    // CRUD DATA BARANG
    // =====================================

    // Mengambil seluruh data barang
    public function getAllBarang()
    {
        $sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu data barang berdasarkan ID
    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }

    // Menambahkan data barang
    public function insertBarang(
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar = null
    ) {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssddis",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Mengubah data barang
    public function updateBarang(
        $id,
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar = null
    ) {
        if ($gambar !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang
                SET nama = ?, kategori = ?, harga_jual = ?,
                    harga_beli = ?, stok = ?, gambar = ?
                WHERE id_barang = ?"
            );

            $stmt->bind_param(
                "ssddisi",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar,
                $id
            );
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang
                SET nama = ?, kategori = ?, harga_jual = ?,
                    harga_beli = ?, stok = ?
                WHERE id_barang = ?"
            );

            $stmt->bind_param(
                "ssddii",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $id
            );
        }

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menghapus data barang
    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // =====================================
    // CRUD USERS DARI LATIHAN SEBELUMNYA
    // =====================================

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menutup koneksi database
    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

        // =====================================
    // AUTENTIKASI USERS
    // =====================================

    // Mencari pengguna berdasarkan email
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }

    // Mendaftarkan pengguna baru
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}