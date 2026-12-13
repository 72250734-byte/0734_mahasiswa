<?php
// helpers.php
declare(strict_types=1);

/**
 * Memulai sesi secara aman jika belum berjalan
 */
function init_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,       // Hancur saat browser ditutup
            'path'     => '/',
            'httponly' => true,    // Mencegah akses cookie via JavaScript (Mitigasi XSS)
            'samesite' => 'Lax'    // Proteksi dari serangan CSRF
        ]);
        session_start(); //memulai sesi
    }
}

/**
 * Mencegah serangan Session Fixation dengan meregenerasi ID Sesi saat login
 */
function regenerate_user_session(array $userData): void {
    init_session();
    session_regenerate_id(true);
    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_id']      = $userData['id_pengguna'];
    $_SESSION['username']     = $userData['username'];
    $_SESSION['nama']         = $userData['nama_lengkap'];
    $_SESSION['role']         = $userData['role'];
    $_SESSION['last_login']    = time();
}

/**
 * Membersihkan input teks dari karakter berbahaya (Pencegahan XSS & Whitespace)
 */
function sanitize_input(string $data): string {
    $data = trim($data);
    $data = stripslashes($data);
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Memastikan pengguna sudah login
 */
function check_auth(): void {
    init_session();
    if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
        header("Location: login.php?status=unauthorized");
        exit();
    }
}

/**
 * Memastikan pengguna memiliki peran tertentu yang diizinkan (Middleware RBAC)
 */
function check_role(array $allowedRoles): void {
    check_auth();
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        echo "<h1 style='color:red; text-align: center; margin-top: 50px;'>403 Akses Ditolak!</h1>";
        echo "<p style='text-align:center;'>Anda tidak memiliki izin untuk mengakses halaman ini.</p>";
        echo "<p style='text-align:center;'><a href='index.php'>Kembali ke Beranda</a></p>";
        exit();
        
    }
}


?>