<?php
// includes/footer.php
?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Materialize Select
        const selects = document.querySelectorAll('select');
        M.FormSelect.init(selects);

        // Inisialisasi Slider Pengumuman
        const sliders = document.querySelectorAll('.slider');
        M.Slider.init(sliders, {
            indicators: true,
            height: 260,
            interval: 5000,
            duration: 600
        });
    });
</script>

</main>
<footer class="page-footer" style="background:#0D47A1; margin-top:30px;">
    <div class="container">
        <div class="row">
            <div class="col s12 m6">
                <h6 class="white-text">DPRD Kabupaten Minahasa</h6>
                <p class="grey-text text-lighten-4">Portal Informasi Publik — Transparansi dan partisipasi masyarakat.</p>
            </div>
            <div class="col s12 m6 right-align">
                <img src="/dprd-portal/assets/img/logo.png" alt="logo" style="height:60px;">
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container">© <?= date('Y') ?> DPRD Kabupaten Minahasa</div>
    </div>
</footer>
<?php include __DIR__ . '/scripts.php'; ?>
</body>

</html>