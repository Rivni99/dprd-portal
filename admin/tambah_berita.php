<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/functions.php';
require_login(['admin']);

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        // hapus gambar jika ada
        $stmt = $pdo->prepare("SELECT gambar FROM informasi WHERE id = ?");
        $stmt->execute([$id]);
        $g = $stmt->fetchColumn();
        if ($g && file_exists(__DIR__ . '/../uploads/' . $g)) unlink(__DIR__ . '/../uploads/' . $g);
        $pdo->prepare("DELETE FROM informasi WHERE id = ?")->execute([$id]);
        echo json_encode(['ok' => 1]);
        exit;
    }

    $judul = trim($_POST['judul']);
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'] ?? 'Umum';
    $prioritas = isset($_POST['prioritas']) ? (int)$_POST['prioritas'] : auto_priority_from_category($kategori);
    $gambarName = null;

    // handle upload
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array(strtolower($ext), $allowed)) {
            $err = "Format gambar tidak diperbolehkan.";
        } else {
            $gambarName = uniqid('img_') . '.' . $ext;
            $dest = __DIR__ . '/../uploads/' . $gambarName;
            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $dest)) {
                $err = "Upload gambar gagal.";
            }
        }
    }

    if (!$err) {
        $stmt = $pdo->prepare("INSERT INTO informasi (judul, isi, kategori, gambar, prioritas, published_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$judul, $isi, $kategori, $gambarName, $prioritas, $_SESSION['user']['id']]);
        header('Location: /dprd-portal/admin/admin_berita.php');
        exit;
    }
}

include __DIR__ . '/../includes/header_admin.php';
?>
<h5>Tambah Berita</h5>
<?php if ($err): ?><div class="card-panel red lighten-5" style="color:#c62828"><?php echo $err; ?></div><?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <div class="input-field">Judul
        <input name="judul" id="judul" required>
        <label for="judul"></label>
    </div>
    <div class="input-field">Kategori
        <input name="kategori" id="kategori">
        <label for="kategori"></label>
    </div>
    <div class="file-field input-field">
        <div class="btn">
            <span>Gambar</span>
            <input type="file" name="gambar" accept="image/*">
        </div>
        <div class="file-path-wrapper">
            <input class="file-path validate" type="text" placeholder="Upload gambar (opsional)">
        </div>
    </div>
    <div class="input-field">
        <select name="prioritas">
            <option value="5">5 - Sangat Penting</option>
            <option value="4">4 - Penting</option>
            <option value="3" selected>3 - Sedang</option>
            <option value="2">2 - Rendah</option>
            <option value="1">1 - Arsip</option>
        </select>
        <label>Pilih Prioritas</label>
    </div>
    <div class="input-field">
        <textarea id="isi" name="isi" class="materialize-textarea" required></textarea>
        <label for="isi">Isi Berita (HTML diperbolehkan)</label>
    </div>
    <button class="btn" type="submit">Simpan</button>
    <a href="/dprd-portal/admin/admin_berita.php" class="btn-flat">Batal</a>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.FormSelect.init(document.querySelectorAll('select'));
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>