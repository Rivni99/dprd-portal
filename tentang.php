<?php
require __DIR__ . '/includes/header.php';
?>

<section class="about-hero">
    <div class="container center-align">
        <h3 class="hero-title">Tentang Portal Informasi DPRD</h3>
        <p class="flow-text hero-subtitle">Transparansi, Akuntabilitas, dan Pelayanan Informasi Publik untuk Masyarakat</p>
    </div>
</section>


<section class="about-content container">
    <div class="row">
        <div class="col s12 m6" data-aos="fade-right">
            <img src="assets/img/kantordprd.jpeg" alt="Gedung DPRD" class="responsive-img z-depth-2">
        </div>
        <div class="col s12 m6" data-aos="fade-left">
            <h5>Visi & Misi</h5>
            <p>
                Minahasa Daerah Pariwisata yang Maju dan Sejahtera
            </p>
            <ul class="collection">
                <li class="collection-item">✅ Mendorong sektor pariwisata sebagai penggerak utama ekonomi daerah.</li>
                <li class="collection-item">✅ Meningkatkan kualitas sumber daya manusia (SDM) agar lebih sehat, cerdas, berbudaya, dan berdaya saing.</li>
                <li class="collection-item">✅ Mengentaskan kemiskinan dan menurunkan angka stunting.</li>
                <li class="collection-item">✅ Mengembangkan sektor unggulan, seperti pertanian, perikanan, dan UMKM.</li>
                <li class="collection-item">✅ Meningkatkan pembangunan infrastruktur yang berwawasan lingkungan.</li>
                <li class="collection-item">✅ Memantapkan tata kelola pemerintahan yang akuntabel dan inovatif berbasis digital untuk pelayanan publik yang prima.</li>
                <li class="collection-item">✅ Mewujudkan kehidupan masyarakat yang maju dan mandiri dengan tetap mempertahankan budaya lokal dan prinsip-prinsip HAM, demokrasi, serta supremasi hukum.</li>
            </ul>
        </div>
    </div>
</section>

<section class="team-section grey lighten-4">
    <div class="container">
        <h4 class="center-align">PIMPINAN DPRD MINAHASA</h4>
        <div class="row">
            <?php
            $tim = [
                ['nama' => 'Robby Longkutoy', 'jabatan' => 'Ketua DPRD', 'foto' => 'assets/img/robby.webp'],
                ['nama' => 'Putri Pontororing', 'jabatan' => 'Wakil Ketua I', 'foto' => 'assets/img/putri.webp'],
                ['nama' => 'Adrie Kamasi', 'jabatan' => 'Wakil Ketua II', 'foto' => 'assets/img/adrie.jpg'],
            ];
            foreach ($tim as $t): ?>
                <div class="col s12 m4" data-aos="zoom-in">
                    <div class="card hoverable">
                        <div class="card-image">
                            <img src="<?php echo $t['foto']; ?>" alt="<?php echo $t['nama']; ?>" class="team-photo">
                        </div>
                        <div class="card-content center-align">
                            <h6 class="team-name"><?php echo $t['nama']; ?></h6>
                            <p class="team-role"><?php echo $t['jabatan']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- <section class="contact-section">
    <div class="container">
        <h4 class="center-align">Hubungi Kami</h4>
        <div class="row">
            <div class="col s12 m8 offset-m2">
                <form id="contactForm">
                    <div class="input-field">
                        <input type="text" id="nama" name="nama" required>
                        <label for="nama">Nama Anda</label>
                    </div>
                    <div class="input-field">
                        <input type="email" id="email" name="email" required>
                        <label for="email">Email</label>
                    </div>
                    <div class="input-field">
                        <textarea id="pesan" name="pesan" class="materialize-textarea" required></textarea>
                        <label for="pesan">Pesan</label>
                    </div>
                    <button class="btn waves-effect waves-light" type="submit">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section> -->

<?php
require __DIR__ . '/includes/footer.php';
?>