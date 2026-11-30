<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/functions.php';

// Ambil semua berita terbaru (tanpa limit)
$stmt = $pdo->prepare("SELECT i.*, u.nama as penulis FROM informasi i LEFT JOIN users u ON i.published_by=u.id");
$stmt->execute();
$beritas_raw = $stmt->fetchAll();

// =================== PRIORITY QUEUE ===================
// Buat kelas priority queue sederhana
class PriorityQueue
{
    private $queue = [];

    public function insert($item, $priority)
    {
        $this->queue[] = ['item' => $item, 'priority' => $priority];
    }

    public function all()
    {
        usort($this->queue, fn($a, $b) => $b['priority'] <=> $a['priority']);
        return array_column($this->queue, 'item');
    }
}

$queue = new PriorityQueue();
foreach ($beritas_raw as $b) {
    $queue->insert($b, $b['prioritas']);
}

// Ambil 6 berita prioritas tertinggi
$beritas = array_slice($queue->all(), 0, 6);

include __DIR__ . '/includes/header.php';
?>

<section class="hero" style="margin-top:20px;">
    <div class="card-panel" style="background-image: url('assets/img/IMG.jpeg'); background-size:cover; background-position:center; color:white; padding:100px 30px;">
        <h3 style="font-weight:700; color: gold;">Portal Informasi Publik DPRD Kabupaten Minahasa</h3>
        <p style="max-width:700px; color: whita;">Transparansi & layanan publik — akses informasi DPRD dengan cepat berdasarkan prioritas urgensi.</p>
        <a href="/dprd-portal/berita.php" class="btn waves-effect" style="background:#FFC107; color:#0D47A1;">Lihat Informasi Terbaru</a>
    </div>
</section>

<section style="margin-top:30px;">
    <h5>Informasi Terbaru & Prioritas</h5>
    <div class="row">
        <?php foreach ($beritas as $b):
            [$label, $color] = priority_label($b['prioritas']);
        ?>
            <div class="col s12 m6 l4" data-aos="fade-up">
                <div class="card hoverable">
                    <div class="card-image">
                        <?php if ($b['gambar'] && file_exists(__DIR__ . '/uploads/' . $b['gambar'])): ?>
                            <img src="/dprd-portal/uploads/<?php echo esc($b['gambar']); ?>" alt="<?php echo esc($b['judul']); ?>" style="height:200px; object-fit:cover;">
                        <?php else: ?>
                            <img src="/dprd-portal/assets/img/hero_bg.jpg" style="height:200px; object-fit:cover;">
                        <?php endif; ?>
                        <span class="badge-prio" style="position:absolute; left:12px; top:12px; background:<?php echo $color; ?>"><?php echo $label; ?></span>
                    </div>
                    <div class="card-content">
                        <span class="card-title" style="font-size:1.05rem;"><?php echo esc($b['judul']); ?></span>
                        <p style="font-size:0.95rem; color:#555;"><?php echo esc(substr(strip_tags($b['isi']), 0, 120)) . '...'; ?></p>
                    </div>
                    <div class="card-action">
                        <a href="/dprd-portal/detail_berita.php?id=<?php echo $b['id']; ?>">Selengkapnya</a>
                        <span class="right grey-text" style="font-size:0.85rem;"><?php echo date('d M Y', strtotime($b['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>