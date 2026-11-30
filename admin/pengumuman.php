<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/functions.php';
session_start();

// Pastikan hanya admin/petugas yang bisa akses
if (!isset($_SESSION['user'])) {
    header('Location: /dprd-portal/login.php');
    exit;
}

// CRUD: Tambah, Edit, Hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $prioritas = (int)($_POST['prioritas'] ?? 3);
    $id_edit = $_POST['id_edit'] ?? '';

    if ($id_edit) {
        // Update pengumuman
        $stmt = $pdo->prepare("UPDATE pengumuman SET judul=?, isi=?, prioritas=? WHERE id=?");
        $stmt->execute([$judul, $isi, $prioritas, $id_edit]);
        $msg = "Pengumuman berhasil diperbarui.";
    } else {
        // Tambah pengumuman baru
        $stmt = $pdo->prepare("INSERT INTO pengumuman (judul, isi, prioritas, created_at, published_by) VALUES (?, ?, ?, NOW(), ?)");
        $stmt->execute([$judul, $isi, $prioritas, $_SESSION['user']['id']]);
        $msg = "Pengumuman baru berhasil ditambahkan.";
    }

    $_SESSION['flash'] = $msg;
    header("Location: pengumuman.php");
    exit;
}

// Hapus pengumuman
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM pengumuman WHERE id=?");
    $stmt->execute([$id]);
    $_SESSION['flash'] = "Pengumuman berhasil dihapus.";
    header("Location: pengumuman.php");
    exit;
}

// Ambil semua data pengumuman
$stmt = $pdo->query("SELECT p.*, u.nama as penulis FROM pengumuman p LEFT JOIN users u ON p.published_by = u.id ORDER BY p.created_at DESC");
$pengumumans = $stmt->fetchAll();

include __DIR__ . '/../includes/header_admin.php';
?>

<div class="container" style="margin-top:30px;">
    <h5>Manajemen Pengumuman</h5>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="card-panel green lighten-4" style="color:#1b5e20;">
            <?= esc($_SESSION['flash']);
            unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <!-- Form Tambah/Edit -->
    <div class="card">
        <div class="card-content">
            <span class="card-title">Tambah / Edit Pengumuman</span>
            <form method="POST">
                <input type="hidden" name="id_edit" id="id_edit">
                <div class="input-field">
                    <input type="text" id="judul" name="judul" required>
                    <label for="judul">Judul Pengumuman</label>
                </div>
                <div class="input-field">
                    <textarea id="isi" name="isi" class="materialize-textarea" required></textarea>
                    <label for="isi">Isi Pengumuman</label>
                </div>
                <div class="input-field">
                    <select name="prioritas" required>
                        <option value="5">5 - Sangat Penting</option>
                        <option value="4">4 - Penting</option>
                        <option value="3" selected>3 - Sedang</option>
                        <option value="2">2 - Rendah</option>
                        <option value="1">1 - Arsip</option>
                    </select>
                    <label>Prioritas</label>
                </div>
                <button type="submit" class="btn waves-effect waves-light">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Tabel Data Pengumuman -->
    <div class="card">
        <div class="card-content">
            <span class="card-title">Daftar Pengumuman</span>
            <table class="striped highlight responsive-table" id="tblPengumuman">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Prioritas</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pengumumans as $i => $p): [$label, $color] = priority_label($p['prioritas']); ?>
                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= esc($p['judul']); ?></td>
                            <td><span class="badge-prio" style="background:<?= $color; ?>"><?= $label; ?></span></td>
                            <td><?= esc($p['penulis'] ?? '-'); ?></td>
                            <td><?= date('d M Y H:i', strtotime($p['created_at'])); ?></td>
                            <td>
                                <a href="#!" class="btn-small blue lighten-1 btn-edit"
                                    data-id="<?= $p['id']; ?>"
                                    data-judul="<?= esc($p['judul']); ?>"
                                    data-isi="<?= esc($p['isi']); ?>"
                                    data-prioritas="<?= $p['prioritas']; ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="pengumuman.php?hapus=<?= $p['id']; ?>" class="btn-small red lighten-1"
                                    onclick="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.FormSelect.init(document.querySelectorAll('select'));

        // Edit data
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('id_edit').value = btn.dataset.id;
                document.getElementById('judul').value = btn.dataset.judul;
                document.getElementById('isi').value = btn.dataset.isi;
                document.querySelector('select[name="prioritas"]').value = btn.dataset.prioritas;
                M.updateTextFields();
                M.FormSelect.init(document.querySelectorAll('select'));
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    });
</script>