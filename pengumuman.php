<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/functions.php';

$start = microtime(true);

// Ambil semua pengumuman terbaru
$pengumuman = $pdo->query("
    SELECT id, judul, isi, prioritas, created_at
    FROM pengumuman
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<h5 style="font-weight:600; margin-bottom:20px;">Semua Pengumuman</h5>

<div class="row">
    <?php if (count($pengumuman)): ?>
        <?php foreach ($pengumuman as $p):
            [$label, $color] = priority_label($p['prioritas']);
        ?>
            <div class="col s12 m6 l4" data-aos="fade-up">
                <div class="card hoverable" style="border-radius:10px; overflow:hidden;">
                    <div class="card-content">
                        <span class="card-title truncate"><?= esc($p['judul']) ?></span>
                        <p><?= esc(substr(strip_tags($p['isi']), 0, 100)) ?>...</p>
                    </div>
                    <div class="card-action">
                        <span class="badge-prio" style="
                            background:<?= $color ?>;
                            padding:5px 10px; border-radius:4px;
                            font-size:0.8rem; font-weight:600;
                            color:white;">
                            <?= $label ?>
                        </span>
                        <a href="#"
                            class="blue-text text-darken-2 btn-detail"
                            data-judul="<?= esc($p['judul']) ?>"
                            data-isi="<?= esc($p['isi']) ?>"
                            style="float:right;">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col s12 center-align" style="margin-top:50px;">
            <i class="fas fa-info-circle fa-2x grey-text"></i>
            <p>Tidak ada pengumuman tersedia.</p>
        </div>
    <?php endif; ?>
</div>

<p style="text-align:right; color:#9e9e9e; font-size:0.8rem;">
    Waktu muat: <?= round(microtime(true) - $start, 3) ?> detik
</p>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const judul = this.dataset.judul;
            const isi = this.dataset.isi;

            Swal.fire({
                title: judul,
                html: `<div style="text-align:left; max-height:400px; overflow-y:auto;">${isi}</div>`,
                width: '600px',
                confirmButtonText: 'Tutup'
            });
        });
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>