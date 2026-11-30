<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/functions.php';
require_login(['admin', 'petugas']); // hanya admin & petugas

// Mengambil data role user yang sedang aktif login
$user_role = $_SESSION['user']['role'] ?? '';

// PERBAIKAN: Mengurutkan dari angka prioritas terbesar (Priority Queue), lalu berdasarkan laporan terbaru
$asp_all = $pdo->query("SELECT * FROM aspirasi ORDER BY prioritas DESC, created_at DESC")->fetchAll();

include __DIR__ . '/../includes/header_admin.php';
?>

<div class="row">
    <div class="col s12">
        <h5>Semua Aspirasi (Priority Queue System)</h5>
        
        <table class="striped" style="margin-top:15px;">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asp_all as $a):
                    [$lab, $color] = priority_label($a['prioritas']); ?>
                    <tr>
                        <td><?= esc($a['nama']); ?></td>
                        <td><?= esc($a['kategori']); ?></td>
                        <td>
                            <span class="white-text" style="padding: 4px 10px; border-radius: 4px; font-weight: 500; background-color: <?= $color; ?>">
                                <?= $lab; ?>
                            </span>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($a['created_at'])); ?></td>
                        <td><?= esc($a['status_verifikasi']); ?></td>
                        <td>
                            <?php if ($user_role !== 'petugas'): ?>
                                <a href="/dprd-portal/admin/detail_aspirasi.php?id=<?= $a['id']; ?>" class="btn-small blue">Detail</a>
                                <button class="btn-small red btnDelete" data-id="<?= $a['id']; ?>">Hapus</button>
                            <?php else: ?>
                                <span class="grey-text text-darken-1" style="font-style: italic; font-size: 0.9rem;">
                                    <i class="fas fa-lock" style="font-size: 0.8rem;"></i> Akses Terkunci
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.btnDelete');

        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;

                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Apakah Anda yakin ingin menghapus aspirasi ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('/dprd-portal/admin/delete_aspirasi.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded'
                                },
                                body: 'id=' + id
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire('Terhapus!', data.message, 'success');
                                    location.reload(); 
                                } else {
                                    Swal.fire('Error', data.message || 'Gagal menghapus', 'error');
                                }
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Terjadi kesalahan: ' + err, 'error');
                            });
                    }
                });
            });
        });
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>