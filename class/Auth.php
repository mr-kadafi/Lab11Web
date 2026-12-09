<?php

class Auth
{
    protected $db;

    public function __construct($database)
    {
        $this->db = $database;
    }

    // Memeriksa apakah pengguna sudah login
    public function check()
    {
        return isset($_SESSION["user"]);
    }

    // Mengambil data pengguna yang sedang login
    public function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Proses registrasi pengguna
    public function register($nama, $email, $password)
    {
        // Memeriksa apakah email sudah digunakan
        if ($this->db->findUserByEmail($email)) {
            return false;
        }

        // Mengamankan password menggunakan password_hash
        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        return $this->db->registerUser(
            $nama,
            $email,
            $passwordHash
        );
    }

    // Proses login pengguna
    public function login($email, $password)
    {
        $user = $this->db->findUserByEmail($email);

        // Memeriksa email dan password
        if (!$user || !password_verify($password, $user["password_hash"])) {
            return false;
        }

        // Memperbarui session ID setelah login
        session_regenerate_id(true);

        // Menyimpan informasi pengguna ke session
        $_SESSION["user"] = [
            "id"    => $user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"]
        ];

        return true;
    }

    // Proses logout pengguna
    public function logout()
    {
        unset($_SESSION["user"]);

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
    }
}
