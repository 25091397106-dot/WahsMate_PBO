
<?php
require_once __DIR__ . '/../db.php';

function order_create(array $data): string {
    $conn = db();
    $status = 'Pesanan diterima';

    $stmt = $conn->prepare(
        'INSERT INTO pesanan
        (user_id, kode_pesanan, nama, telepon, layanan, berat, jemput, alamat, pembayaran, total, status)
        VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->bind_param(
        'isssdissis',
        $data['user_id'],
        $data['nama'],
        $data['telepon'],
        $data['layanan'],
        $data['berat'],
        $data['jemput'],
        $data['alamat'],
        $data['pembayaran'],
        $data['total'],
        $status
    );

    $stmt->execute();

    $id = (int) $conn->insert_id;
    $code = 'WM' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);

    $update = $conn->prepare(
        'UPDATE pesanan SET kode_pesanan = ? WHERE id = ?'
    );
    $update->bind_param('si', $code, $id);
    $update->execute();

    return $code;
}

function orders_for_customer(int $userId): array {
    $stmt = db()->prepare(
        'SELECT * FROM pesanan WHERE user_id = ? ORDER BY id DESC'
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function orders_all(): array {
    $sql = 'SELECT p.*, u.email
            FROM pesanan p
            LEFT JOIN users u ON u.id = p.user_id
            ORDER BY p.id DESC';

    return db()->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function order_by_id(int $id): ?array {
    $stmt = db()->prepare(
        'SELECT * FROM pesanan WHERE id = ? LIMIT 1'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    return $row ?: null;
}

// Menentukan tahapan status berdasarkan jenis layanan.
function order_status_options(string $serviceCode): array {
    $serviceCode = strtolower(trim($serviceCode));

    $steps = match ($serviceCode) {
        'cuci_kering' => [
            'Sedang dicuci',
            'Sedang dikeringkan'
        ],

        'setrika' => [
            'Sedang disetrika'
        ],

        'cuci_setrika' => [
            'Sedang dicuci',
            'Sedang dikeringkan',
            'Sedang disetrika'
        ],

        default => [
            'Sedang dicuci',
            'Sedang dikeringkan',
            'Sedang disetrika'
        ],
    };

    return array_merge(
        ['Pesanan diterima'],
        $steps,
        ['Siap diambil', 'Selesai', 'Dibatalkan']
    );
}

// Penjelasan setiap status untuk pelanggan.
function order_status_description(string $status): string {
    $descriptions = [
        'Pesanan diterima' =>
            'Pesanan sudah diterima dan menunggu pengerjaan.',

        'Sedang dicuci' =>
            'Pakaian sedang melalui proses pencucian.',

        'Sedang dikeringkan' =>
            'Pakaian sedang dikeringkan setelah dicuci.',

        'Sedang disetrika' =>
            'Pakaian sedang disetrika dan dirapikan.',

        'Siap diambil' =>
            'Laundry sudah selesai dan siap diambil atau diserahkan.',

        'Selesai' =>
            'Pesanan telah selesai dan diterima pelanggan.',

        'Dibatalkan' =>
            'Pesanan ini telah dibatalkan.',

        'Sedang diproses' =>
            'Pesanan sedang dikerjakan oleh petugas laundry.',
    ];

    return $descriptions[$status]
        ?? 'Status pesanan sedang diperbarui.';
}

function order_counts(?int $userId = null): array {
    $sql = "SELECT COUNT(*) total,
                   SUM(status = 'Pesanan diterima') baru,
                   SUM(status IN (
                       'Sedang dicuci',
                       'Sedang dikeringkan',
                       'Sedang disetrika',
                       'Sedang diproses'
                   )) proses,
                   SUM(status = 'Selesai') selesai
            FROM pesanan";

    if ($userId === null) {
        return db()->query($sql)->fetch_assoc() ?: [];
    }

    $sql .= ' WHERE user_id = ?';

    $stmt = db()->prepare($sql);
    $stmt->bind_param('i', $userId);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc() ?: [];
}

function order_update_status(
    int $id,
    string $status,
    string $note = ''
): void {
    $stmt = db()->prepare(
        'UPDATE pesanan SET status = ?, catatan_admin = ? WHERE id = ?'
    );

    $stmt->bind_param('ssi', $status, $note, $id);
    $stmt->execute();
}