<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require_login(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        // Ambil file lampiran jika ada
        $stmt = $pdo->prepare("SELECT lampiran FROM aspirasi WHERE id = ?");
        $stmt->execute([$id]);
        $asp = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($asp) {
            if ($asp['lampiran']) {
                $file = __DIR__ . '/../uploads/' . $asp['lampiran'];
                if (file_exists($file)) unlink($file);
            }

            // Hapus dari database
            $stmtDel = $pdo->prepare("DELETE FROM aspirasi WHERE id = ?");
            $stmtDel->execute([$id]);

            echo json_encode(['success' => true, 'message' => 'Aspirasi berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Aspirasi tidak ditemukan.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diperbolehkan.']);
}
