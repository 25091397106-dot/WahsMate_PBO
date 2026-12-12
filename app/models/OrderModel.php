<?php
require_once __DIR__ . '/../db.php';
function order_create(array $data): string {
    $conn = db();
    $status = 'Pesanan diterima';
    $stmt = $conn->prepare('INSERT INTO pesanan (user_id, kode_pesanan, nama, telepon, layanan, berat, jemput, alamat, pembayaran, total, status) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('isssdissis', $data['user_id'], $data['nama'], $data['telepon'], $data['layanan'], $data['berat'], $data['jemput'], $data['alamat'], $data['pembayaran'], $data['total'], $status);
    $stmt->execute();
    $id = (int) $conn->insert_id;
    $code = 'WM' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    $update = $conn->prepare('UPDATE pesanan SET kode_pesanan = ? WHERE id = ?');
    $update->bind_param('si', $code, $id); $update->execute();
    return $code;
}
function orders_for_customer(int $userId): array {
    $stmt = db()->prepare('SELECT * FROM pesanan WHERE user_id = ? ORDER BY id DESC');
    $stmt->bind_param('i', $userId); $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function orders_all(): array {
    $sql = 'SELECT p.*, u.email FROM pesanan p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.id DESC';
    return db()->query($sql)->fetch_all(MYSQLI_ASSOC);
}
function order_counts(?int $userId = null): array {
    if ($userId === null) {
        $result = db()->query("SELECT COUNT(*) total, SUM(status = 'Pesanan diterima') baru, SUM(status = 'Sedang diproses') proses, SUM(status = 'Selesai') selesai FROM pesanan");
        return $result->fetch_assoc() ?: [];
    }
    $stmt = db()->prepare("SELECT COUNT(*) total, SUM(status = 'Pesanan diterima') baru, SUM(status = 'Sedang diproses') proses, SUM(status = 'Selesai') selesai FROM pesanan WHERE user_id = ?");
    $stmt->bind_param('i', $userId); $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: [];
}
function order_update_status(int $id, string $status, string $note = ''): void {
    $stmt = db()->prepare('UPDATE pesanan SET status = ?, catatan_admin = ? WHERE id = ?');
    $stmt->bind_param('ssi', $status, $note, $id); $stmt->execute();
}
