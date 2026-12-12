<?php
require_once __DIR__ . '/../db.php';
function services_all(): array {
    return db()->query('SELECT * FROM layanan ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
}
function services_active(): array {
    return db()->query('SELECT * FROM layanan WHERE aktif = 1 ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
}
function service_by_code(string $kode): ?array {
    $stmt = db()->prepare('SELECT * FROM layanan WHERE kode = ? AND aktif = 1 LIMIT 1');
    $stmt->bind_param('s', $kode); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
}
function service_save(?int $id, string $kode, string $nama, int $harga, string $deskripsi, int $aktif): void {
    if ($id) {
        $stmt = db()->prepare('UPDATE layanan SET kode = ?, nama = ?, harga = ?, deskripsi = ?, aktif = ? WHERE id = ?');
        $stmt->bind_param('ssisii', $kode, $nama, $harga, $deskripsi, $aktif, $id);
    } else {
        $stmt = db()->prepare('INSERT INTO layanan (kode, nama, harga, deskripsi, aktif) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssisi', $kode, $nama, $harga, $deskripsi, $aktif);
    }
    $stmt->execute();
}
function service_delete(int $id): void {
    $stmt = db()->prepare('DELETE FROM layanan WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
}
