<?php
require_once __DIR__ . '/../db.php';
function user_by_email(string $email): ?array {
    $stmt = db()->prepare('SELECT id, nama, email, telepon, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
}
function user_register(string $nama, string $email, string $telepon, string $password): int {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO users (nama, email, telepon, password, role) VALUES (?, ?, ?, ?, \'pelanggan\')');
    $stmt->bind_param('ssss', $nama, $email, $telepon, $hash); $stmt->execute();
    return (int) db()->insert_id;
}
function user_customers(): array {
    $result = db()->query("SELECT id, nama, email, telepon, created_at FROM users WHERE role = 'pelanggan' ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}
function ensure_default_admin(): void {
    $email = 'admin@washmate.test';
    if (user_by_email($email)) return;
    $nama = 'Admin WashMate'; $telepon = '080000000000';
    $hash = password_hash('Admin123!', PASSWORD_DEFAULT); $role = 'admin';
    $stmt = db()->prepare('INSERT INTO users (nama, email, telepon, password, role) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssss', $nama, $email, $telepon, $hash, $role); $stmt->execute();
}
