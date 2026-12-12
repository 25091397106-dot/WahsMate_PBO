<?php
require_once __DIR__ . '/../models/UserModel.php';
verify_csrf();
$action = $_POST['action'] ?? '';
if ($action === 'login') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $requestedRole = $_POST['role'] ?? 'pelanggan';
    $user = user_by_email($email);
    if (!$user || !password_verify($password, $user['password']) || $user['role'] !== $requestedRole) {
        set_flash('danger', 'Email, password, atau jenis akun tidak sesuai.');
        redirect(url('index.php?page=login&role=' . urlencode($requestedRole)));
    }
    session_regenerate_id(true);
    unset($user['password']); $_SESSION['user'] = $user;
    redirect(url('index.php?page=' . ($user['role'] === 'admin' ? 'admin' : 'customer')));
}
if ($action === 'register') {
    $nama = trim($_POST['nama'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
    $telepon = trim($_POST['telepon'] ?? ''); $password = $_POST['password'] ?? '';
    if (mb_strlen($nama) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9]{10,15}$/', $telepon) || strlen($password) < 8) {
        set_flash('danger', 'Periksa kembali data. Password minimal 8 karakter dan nomor HP 10–15 digit.');
        redirect(url('index.php?page=register'));
    }
    if (user_by_email($email)) {
        set_flash('danger', 'Email sudah terdaftar. Silakan login.');
        redirect(url('index.php?page=register'));
    }
    user_register($nama, $email, $telepon, $password);
    set_flash('success', 'Registrasi berhasil. Silakan login menggunakan akun pelanggan.');
    redirect(url('index.php?page=login&role=pelanggan'));
}
if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    redirect(url('index.php?page=welcome'));
}
redirect(url('index.php?page=welcome'));
