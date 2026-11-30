<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/functions.php';

require_login(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM informasi WHERE id = ?");
$stmt->execute([$id]);
$b = $stmt->fetch();

$err = '';
$notFound = false;

if (!$b) {
    // Tandai jika berita tidak ditemukan
    $notFound = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$notFound) {
    $judul = trim($_POST['judul']);
    $kategori = $_POST['kategori'];
    $isi = $_POST['isi'];
    $prioritas = (int)$_POST['prioritas'];

    // Handle gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambarName = uniqid('img_') . '.' . $ext;
        $dest = __DIR__ . '/../uploads/' . $gambarName;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $dest)) {
            // hapus gambar lama
            if ($b['gambar'] && file_exists(__DIR__ . '/../uploads/' . $b['gambar'])) {
                unlink(__DIR__ . '/../uploads/' . $b['gambar']);
            }
            $pdo->prepare("UPDATE informasi SET judul=?, isi=?, kategori=?, gambar=?, prioritas=?, updated_at=NOW() WHERE id=?")
                ->execute([$judul, $isi, $kategori, $gambarName, $prioritas, $id]);
        } else {
            $err = "Upload gambar gagal.";
        }
    } else {
        $pdo->prepare("UPDATE informasi SET judul=?, isi=?, kategori=?, prioritas=?, updated_at=NOW() WHERE id=?")
            ->execute([$judul, $isi, $kategori, $prioritas, $id]);
    }

    if (!$err) {
        header('Location: /dprd-portal/admin/admin_berita.php');
        exit;
    }
}

include __DIR__ . '/../includes/header_admin.php';
?>

<h5>Edit Berita</h5>

<?php if ($notFound): ?>
    <div class="card-panel red lighten-5" style="color:#c62828">
        Berita tidak ditemukan. <a href="/dprd-portal/admin/admin_berita.php">Kembali ke daftar berita</a>
    </div>
<?php else: ?>
    <?php if ($err): ?>
        <div class="card-panel red lighten-5" style="color:#c62828"><?php echo $err; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="input-field">
            <input name="judul" value="<?php echo esc($b['judul']); ?>" id="judul" required>
            <label class="active" for="judul">Judul</label>
        </div>

        <div class="input-field">
            <input name="kategori" id="kategori" value="<?php echo esc($b['kategori']); ?>">
            <label class="active" for="kategori">Kategori</label>
        </div>

        <div class="file-field input-field">
            <div class="btn"><span>Ganti Gambar</span><input type="file" name="gambar" accept="image/*"></div>
            <div class="file-path-wrapper"><input class="file-path validate" type="text" placeholder="Upload gambar (opsional)"></div>
        </div>

        <div class="input-field">
            <select name="prioritas">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?php echo $i; ?>" <?php if ($b['prioritas'] == $i) echo 'selected'; ?>><?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
            <label>Pilih Prioritas</label>
        </div>

        <div class="input-field">
            <textarea id="isi" name="isi" class="materialize-textarea"><?php echo esc($b['isi']); ?></textarea>
            <label class="active" for="isi">Isi Berita</label>
        </div>

        <button class="btn">Simpan</button>
        <a href="/dprd-portal/admin/admin_berita.php" class="btn-flat">Batal</a>
    </form>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.FormSelect.init(document.querySelectorAll('select'));
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>