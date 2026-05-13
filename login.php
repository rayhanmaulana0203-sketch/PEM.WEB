<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    // Menggunakan md5 sesuai instruksi tugas Anda
    $password = md5($_POST['password']);

    try {
        $sql = "SELECT * FROM users WHERE username=? AND password=?";
        $ps = $dbh->prepare($sql);
        $ps->execute([$username, $password]);
        $user = $ps->fetch();

        if ($user) {
            // Sesuai tugas: simpan ke session MEMBER
            $_SESSION['MEMBER'] = $user; 
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            echo "<script>alert('Login Berhasil!'); window.location.href='index.php?hal=main';</script>";
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    } catch (PDOException $e) {
        $error = "Terjadi kesalahan database: " . $e->getMessage();
    }
}
?>