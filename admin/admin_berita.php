<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/functions.php';

require_login(['petugas','admin']);

include __DIR__ . '/../includes/header_admin.php';

$stmt = $pdo->query("SELECT i.*, u.nama as penulis FROM informasi i LEFT JOIN users u ON i.published_by=u.id ORDER BY i.created_at DESC");
$rows = $stmt->fetchAll();
?>

<h5>Kelola Berita</h5>
<a href="/dprd-portal/admin/tambah_berita.php" class="btn">Tambah Berita</a>
<table class="striped datatable" style="margin-top:15px;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Prioritas</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo esc($r['judul']); ?></td>
                <td><?php echo esc($r['kategori']); ?></td>
                <td><?php echo $r['prioritas']; ?></td>
                <td><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
                <td>               
                    <a href="/dprd-portal/admin/edit_berita.php?id=<?php echo $r['id']; ?>" class="btn-small orange">Edit</a> 
                    <a href="/dprd-portal/admin/lihat_komentar.php?id=<?php echo $r['id']; ?>" class="btn-small blue">Lihat Komentar</a>
                    <a href="#" class="delete-berita btn-small red" data-id="<?php echo $r['id']; ?>">Hapus</a>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
    $(document).on('click', '.delete-berita', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus berita?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true
        }).then((res) => {
            if (res.isConfirmed) {
                $.post('/dprd-portal/admin/tambah_berita.php', {
                    action: 'delete',
                    id: id
                }, function(resp) {
                    location.reload();
                });
            }
        });
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>