<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/functions.php';

$start = microtime(true); // untuk tes waktu load

// Ambil filter dari GET
$filter_prioritas = isset($_GET['prioritas']) ? (int)$_GET['prioritas'] : 0;
$filter_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

// === Query pengumuman terbaru ===
$pengumuman = $pdo->query("
    SELECT id, judul, isi, created_at 
    FROM informasi 
    WHERE kategori = 'Pengumuman' 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// === Query utama berita / informasi ===
$sql = "SELECT i.*, u.nama AS penulis 
        FROM informasi i 
        LEFT JOIN users u ON i.published_by = u.id 
        WHERE 1=1";
$params = [];

if ($filter_prioritas) {
    $sql .= " AND i.prioritas = ?";
    $params[] = $filter_prioritas;
}
if ($filter_kategori !== '') {
    $sql .= " AND i.kategori LIKE ?";
    $params[] = "%$filter_kategori%";
}

$sql .= " ORDER BY i.prioritas DESC, i.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$beritas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<h5 style="font-weight:600; margin-bottom:20px;">Informasi Publik</h5>

<!-- ===================== CARD PENGUMUMAN SLIDER ===================== -->
<?php if (count($pengumuman)): ?>
    <div class="card z-depth-2" style="border-radius:10px; overflow:hidden; margin-bottom:25px;">
        <div class="card-content" style="padding:0;">
            <div class="slider">
                <ul class="slides">
                    <?php foreach ($pengumuman as $p): ?>
                        <li style="background:#fafafa;">
                            <div class="caption center-align" style="color:black; padding:20px;">
                                <h5 style="font-weight:600; color:#0D47A1;">
                                    <?= esc($p['judul']) ?>
                                </h5>
                                <p class="flow-text" style="color:#212121; max-width:700px; margin:auto;">
                                    <?= esc(substr(strip_tags($p['isi']), 0, 120)) ?>...
                                </p>
                                <br>
                                <a href="/dprd-portal/detail_berita.php?id=<?= $p['id'] ?>"
                                    class="btn blue darken-2 waves-effect waves-light">
                                    Lihat Detail
                                </a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- ===================== FILTER BERITA ===================== -->
<div class="card-panel z-depth-1" style="border-radius:10px;">
    <form method="GET" class="row" id="filterForm">
        <div class="input-field col s12 m4">
            <select name="prioritas">
                <option value="" <?= !$filter_prioritas ? 'selected' : '' ?>>Semua Prioritas</option>
                
                <!-- PERBAIKAN: Mengubah angka perulangan awal dari 5 menjadi 6 agar kategori 'Darurat' bisa difilter oleh masyarakat -->
                <?php for ($i = 6; $i >= 1; $i--):
                    [$lab] = priority_label($i); ?>
                    <option value="<?= $i ?>" <?= $filter_prioritas == $i ? 'selected' : '' ?>>
                        <?= $i . ' - ' . $lab ?>
                    </option>
                <?php endfor; ?>
            </select>
            <label>Filter Prioritas</label>
        </div>

        <div class="input-field col s12 m4">
            <input id="kategori" name="kategori" type="text" value="<?= esc($filter_kategori) ?>">
            <label for="kategori">Kategori</label>
        </div>

        <div class="col s12 m4" style="display:flex; align-items:center;">
            <button class="btn waves-effect waves-light" type="submit" style="margin-right:10px;">Filter</button>
            <a href="/dprd-portal/berita.php" class="btn-flat">Reset</a>
            <a href="/dprd-portal/pengumuman.php" class="btn blue darken-3 waves-effect waves-light">
                Pengumuman
            </a>
        </div> <!-- PERBAIKAN: Menutup tag div col yang tadi sempat hilang di kode lama -->
    </form>
</div>

<!-- ===================== DAFTAR BERITA ===================== -->
<div class="row" id="beritaContainer">
    <?php if (count($beritas)): ?>
        <?php foreach ($beritas as $b):
            [$label, $color] = priority_label($b['prioritas']);
            $gambar = !empty($b['gambar'])
                ? "/dprd-portal/uploads/" . esc($b['gambar'])
                : "/dprd-portal/assets/img/hero_bg.jpg";
        ?>
            <div class="col s12 m6 l4" data-aos="fade-up">
                <div class="card hoverable" style="border-radius:10px; overflow:hidden;">
                    <div class="card-image">
                        <img src="<?= $gambar ?>" alt="gambar" style="height:200px; object-fit:cover;">
                        <span class="badge-prio" style="
                        position:absolute; left:12px; top:12px;
                        background:<?= $color ?>;
                        padding:5px 12px; border-radius:6px;
                        font-size:0.8rem; font-weight:600;
                        color:white;">
                            <?= $label ?>
                        </span>
                    </div>
                    <div class="card-content">
                        <span class="card-title truncate"><?= esc($b['judul']) ?></span>
                        <p><?= esc(substr(strip_tags($b['isi']), 0, 150)) ?>...</p>
                    </div>
                    <div class="card-action">
                        <a href="/dprd-portal/detail_berita.php?id=<?= $b['id'] ?>" class="blue-text text-darken-2">
                            Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col s12 center-align" style="margin-top:50px;">
            <i class="fas fa-info-circle fa-2x grey-text"></i>
            <p>Tidak ada informasi yang ditemukan.</p>
        </div>
    <?php endif; ?>
</div>

<!-- ===================== WAKTU EKSEKUSI ===================== -->
<p style="text-align:right; color:#9e9e9e; font-size:0.8rem;">
    Waktu muat: <?= round(microtime(true) - $start, 3) ?> detik
</p>

<?php include __DIR__ . '/includes/footer.php'; ?>