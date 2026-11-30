<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/functions.php';
require __DIR__ . '/../config/functions_email.php';
require_login(['admin', 'petugas']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM aspirasi WHERE id = ?");
$stmt->execute([$id]);
$asp = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$asp) {
    header('Location: /dprd-portal/admin/aspirasi.php');
    exit;
}

// --- Tangani aksi POST (Terima / Tolak) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $action = $_POST['action'] ?? '';
    $status = '';
    $status_verifikasi = '';
    $subject = '';
    $message = '';

    // PERBAIKAN 1: Validasi POST mendukung status 'pending' ATAU 'baru'
    if ($asp['status_verifikasi'] === 'pending' || $asp['status_verifikasi'] === 'baru') {
        if ($action === 'terima') {
            $status = 'Diterima';
            $status_verifikasi = 'terverifikasi';
            $subject = "🎉 Aspirasi Anda Diterima!";
            $message = "
            <p>Halo {$asp['nama']},</p>
            <p>Aspirasi Anda mengenai kategori <strong>{$asp['kategori']}</strong> telah <strong>diterima</strong> dan akan segera ditindaklanjuti.</p>
            <p><strong>Pesan Anda:</strong><br>" . nl2br(htmlspecialchars($asp['pesan'])) . "</p>
            <p>Terima kasih atas partisipasi Anda. Masukan Anda sangat berarti untuk kemajuan pelayanan publik.</p>
            <p>Salam,<br><strong>Tim DPRD Portal</strong></p>";
        } elseif ($action === 'tolak') {
            $status = 'Ditolak';
            $status_verifikasi = 'ditolak';
            $subject = "⚠️ Aspirasi Anda Ditolak";
            $message = "
            <p>Halo {$asp['nama']},</p>
            <p>Aspirasi Anda mengenai kategori <strong>{$asp['kategori']}</strong> sayangnya <strong>tidak dapat diterima</strong> saat ini.</p>
            <p><strong>Pesan Anda:</strong><br>" . nl2br(htmlspecialchars($asp['pesan'])) . "</p>
            <p>Silakan periksa kembali aspirasi Anda atau hubungi kami untuk informasi lebih lanjut.</p>
            <p>Salam,<br><strong>Tim DPRD Portal</strong></p>";
        }

        if ($status) {
            // Update status + status_verifikasi di database
            $stmtUpdate = $pdo->prepare("UPDATE aspirasi SET status = ?, status_verifikasi = ? WHERE id = ?");
            $stmtUpdate->execute([$status, $status_verifikasi, $id]);

            // Kirim email
            $resultEmail = sendEmailGmail([$asp['kontak']], $subject, $message);

            echo json_encode([
                'success' => true,
                'status' => $status,
                'email' => $resultEmail === true ? 'Email berhasil dikirim' : "Gagal kirim email: $resultEmail"
            ]);
            exit;
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Aspirasi sudah diproses sebelumnya.'
        ]);
        exit;
    }
}

// Ambil label prioritas
[$label, $color] = priority_label($asp['prioritas']);
include __DIR__ . '/../includes/header_admin.php';
?>

<h5>Detail Aspirasi</h5>
<div class="card" style="padding:20px;">
    <p><strong>Nama:</strong> <?= esc($asp['nama']) ?></p>
    <p><strong>Kontak:</strong> <?= esc($asp['kontak']) ?></p>
    <p><strong>Kategori:</strong> <?= esc($asp['kategori']) ?></p>
    <p><strong>Prioritas:</strong> <?= $asp['prioritas'] . ' - ' . $label ?></p>
    
    <p><strong>Status:</strong> <span id="statusAspirasi"><?= ($asp['status_verifikasi'] === 'baru' || $asp['status'] === 'baru') ? 'Pending' : esc($asp['status']) ?></span></p>
    <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($asp['created_at'])) ?></p>

    <hr>
    <h6>Pesan:</h6>
    <div style="font-size:1.1rem; padding:10px; border:1px solid #ccc; border-radius:6px; background:#f9f9f9;">
        <?= nl2br(esc($asp['pesan'])) ?: '<em>Pesan kosong</em>' ?>
    </div>

    <div style="margin-top:15px;">
        <?php if ($asp['status_verifikasi'] === 'pending' || $asp['status_verifikasi'] === 'baru'): ?>
            <button class="btn green" id="btnTerima" data-id="<?= $asp['id'] ?>">Terima</button>
            <button class="btn red" id="btnTolak" data-id="<?= $asp['id'] ?>">Tolak</button>
        <?php endif; ?>
        <a href="/dprd-portal/admin/aspirasi.php" class="btn grey">Kembali</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSpan = document.getElementById('statusAspirasi');

    function aksiAspirasi(action, id) {
        Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin ${action} aspirasi ini?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `action=${action}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        statusSpan.textContent = data.status;
                        document.getElementById('btnTerima')?.remove();
                        document.getElementById('btnTolak')?.remove();
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            html: data.email,
                            timer: 2500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Info', data.message || 'Terjadi kesalahan', 'info');
                    }
                })
                .catch(err => {
                    Swal.fire('Error', 'Terjadi kesalahan: ' + err, 'error');
                });
            }
        });
    }

    document.getElementById('btnTerima')?.addEventListener('click', () => aksiAspirasi('terima', <?= $asp['id'] ?>));
    document.getElementById('btnTolak')?.addEventListener('click', () => aksiAspirasi('tolak', <?= $asp['id'] ?>));
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>