<?php
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function rupiah($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
}
function url(string $path = ''): string {
    return BASE_URL . ltrim($path, '/');
}
function redirect(string $destination): never {
    header('Location: ' . $destination);
    exit;
}
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}
function verify_csrf(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid. Silakan kembali dan coba lagi.');
    }
}
function set_flash(string $type, string $message): void {
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $flash = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return $flash;
}
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}
function is_logged_in(): bool {
    return current_user() !== null;
}
function require_login(): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan login terlebih dahulu.');
        redirect(url('index.php?page=welcome'));
    }
}
function require_role(string $role): void {
    require_login();
    if ((current_user()['role'] ?? '') !== $role) {
        set_flash('danger', 'Kamu tidak memiliki akses ke halaman tersebut.');
        redirect(url('index.php?page=' . (current_user()['role'] === 'admin' ? 'admin' : 'customer')));
    }
}
function format_tanggal(?string $date): string {
    if (!$date) return '-';
    return date('d/m/Y H:i', strtotime($date));
}
