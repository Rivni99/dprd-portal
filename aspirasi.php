<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/functions.php';
require __DIR__ . '/config/functions_email.php';

// --- LOGIKA BARU: Tangani pencarian data kode tiket via AJAX POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'track') {
    header('Content-Type: application/json');
    $tiket = strtoupper(trim($_POST['kode_tiket'] ?? ''));

    if (!$tiket) {
        echo json_encode(['success' => false, 'message' => 'Masukkan kode tiket terlebih dahulu.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM aspirasi WHERE kode_tiket = ?");
    $stmt->execute([$tiket]);
    $report = $stmt->fetch();

    if ($report) {
        // Terjemahkan status database ke teks masyarakat
        $status_text = 'Pending';
        $status_color = '#fbc02d'; // Kuning

        if ($report['status_verifikasi'] === 'terverifikasi') {
            $status_text = 'Terverifikasi';
            $status_color = '#388e3c'; // Hijau
        } elseif ($report['status_verifikasi'] === 'ditolak') {
            $status_text = 'Ditolak';
            $status_color = '#d32f2f'; // Merah
        }

        echo json_encode([
            'success' => true,
            'data' => [
                'kategori' => esc($report['kategori']),
                'tanggal' => date('d M Y H:i', strtotime($report['created_at'])),
                'status' => $status_text,
                'color' => $status_color
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Kode tiket tidak ditemukan. Periksa kembali pengetikan Anda.']);
    }
    exit;
}

// --- Tangani request POST AJAX untuk Kirim Aspirasi ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    error_reporting(0);

    $nama = trim($_POST['nama'] ?? '');
    $kontak = trim($_POST['kontak'] ?? '');
    $kategori = trim($_POST['kategori'] ?? 'Umum');
    $pesan = trim($_POST['pesan'] ?? '');

    $file_name_db = null;
    $error_file = '';
    $success = false;
    $generated_ticket = '';

    // --- Upload file opsional ---
    if (!empty($_FILES['lampiran']['name'])) {
        $allowed_types = [
            'image/jpeg', 'image/png', 'image/gif', 'application/pdf', 
            'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        $max_size = 5 * 1024 * 1024; // 5MB

        if ($_FILES['lampiran']['error'] === UPLOAD_ERR_OK) {
            if (!in_array($_FILES['lampiran']['type'], $allowed_types)) {
                $error_file = "Tipe file tidak diperbolehkan.";
            } elseif ($_FILES['lampiran']['size'] > $max_size) {
                $error_file = "Ukuran file terlalu besar (maks 5MB).";
            } else {
                $ext = pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION);
                $file_name_db = uniqid('file_') . "." . $ext;
                $upload_dir = __DIR__ . '/uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                if (!move_uploaded_file($_FILES['lampiran']['tmp_name'], $upload_dir . $file_name_db)) {
                    $error_file = "Gagal upload file.";
                }
            }
        } else {
            $error_file = "Terjadi kesalahan saat mengupload file.";
        }
    }

    // --- Validasi & simpan ---
    if ($nama && $pesan && !$error_file) {
        $prior = auto_priority_from_category($kategori);

        // PERBAIKAN: Generate kode unik otomatis sepanjang 6 karakter (Contoh: ASP-F7A9C2)
        $generated_ticket = 'ASP-' . strtoupper(substr(uniqid(), 7, 6));

        // PERBAIKAN: Kolom kode_tiket diikutkan dalam SQL Insert
        $stmt = $pdo->prepare("INSERT INTO aspirasi (kode_tiket, nama, kontak, kategori, pesan, prioritas, lampiran, status_verifikasi) VALUES (?,?,?,?,?,?,?, 'pending')");
        $stmt->execute([$generated_ticket, $nama, $kontak, $kategori, $pesan, $prior, $file_name_db]);
        $success = true;

        // --- Kirim email ke admin ---
        $stmtAdmin = $pdo->prepare("SELECT email FROM users WHERE role='admin'");
        $stmtAdmin->execute();
        $adminEmails = $stmtAdmin->fetchAll(PDO::FETCH_COLUMN);

        if ($adminEmails) {
            $attachments = [];
            if ($file_name_db) $attachments[] = __DIR__ . '/uploads/' . $file_name_db;

            $subject = "Aspirasi Baru dari $nama [{$generated_ticket}]";
            $body = "
            <div style='font-family:Arial,sans-serif;color:#333;line-height:1.5;'>
                <h2 style='color:#2e7d32;'>📬 Aspirasi Baru Masuk</h2>
                <p>Kode Tiket Pelapor: <strong>{$generated_ticket}</strong></p>
                <table style='width:100%;border-collapse:collapse;'>
                    <tr><td style='font-weight:bold;padding:5px;border:1px solid #ddd;'>Nama</td><td style='padding:5px;border:1px solid #ddd;'>{$nama}</td></tr>
                    <tr><td style='font-weight:bold;padding:5px;border:1px solid #ddd;'>Kontak</td><td style='padding:5px;border:1px solid #ddd;'>{$kontak}</td></tr>
                    <tr><td style='font-weight:bold;padding:5px;border:1px solid #ddd;'>Kategori</td><td style='padding:5px;border:1px solid #ddd;'>{$kategori}</td></tr>
                    <tr><td style='font-weight:bold;padding:5px;border:1px solid #ddd;'>Prioritas</td><td style='padding:5px;border:1px solid #ddd;'>{$prior}</td></tr>
                    <tr><td style='font-weight:bold;padding:5px;border:1px solid #ddd;'>Pesan</td><td style='padding:5px;border:1px solid #ddd;'>" . nl2br(htmlspecialchars($pesan)) . "</td></tr>
                </table>
            </div>";

            $result = sendEmailGmail($adminEmails, $subject, $body, $attachments);
            if ($result !== true) $error_file = "Gagal kirim email: $result";
        } else {
            $error_file = "Tidak ada email admin ditemukan!";
        }
    }

    // --- Kembalikan JSON ---
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success && !$error_file,
        'ticket' => $generated_ticket, // Kirim kode tiket ke Javascript SweetAlert2
        'message' => $success && !$error_file ? 'Aspirasi berhasil terkirim.' : ($error_file ?: 'Terjadi kesalahan.')
    ]);
    exit;
}

// --- Tampilkan form (GET request) ---
include __DIR__ . '/includes/header.php';
?>

<div class="row" style="margin-top: 20px;">
    
    <div class="col s12 l7">
        <div class="card" style="border-radius: 8px;">
            <div class="card-content">
                <h5 style="font-weight: 600; margin-bottom: 20px; color: #0D47A1;"><i class="fas fa-paper-plane"></i> Kirim Aspirasi Masyarakat</h5>
                <form method="POST" id="aspirasiForm" enctype="multipart/form-data">
                    <div class="input-field">
                        <input id="nama" name="nama" type="text" required>
                        <label for="nama">Nama</label>
                    </div>
                    <div class="input-field">
                        <input id="kontak" name="kontak" type="email" required>
                        <label for="kontak">Kontak (wajib - email)</label>
                    </div>
                    <div class="input-field">
                        <select name="kategori" required>
                            <?php
                            $options = ['Darurat', 'Kebijakan', 'Kegiatan', 'Sosialisasi', 'Pengumuman', 'Umum'];
                            foreach ($options as $opt) {
                                echo "<option value='$opt'>$opt</option>";
                            }
                            ?>
                        </select>
                        <label>Kategori</label>
                    </div>
                    <div class="input-field">
                        <textarea id="pesan" name="pesan" class="materialize-textarea" required></textarea>
                        <label for="pesan">Pesan / Aspirasi</label>
                    </div>
                    <div class="file-field input-field">
                        <div class="btn blue darken-2"><span>Lampiran (Wajib)</span><input type="file" name="lampiran"></div>
                        <div class="file-path-wrapper"><input class="file-path validate" type="text" placeholder="Dokumen atau gambar"></div>
                    </div>
                    <button class="btn blue darken-3" type="submit" style="width: 100%; border-radius: 4px; font-weight: 600;">Kirim Aspirasi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col s12 l5">
        <div class="card" style="border-radius: 8px; border-top: 4px solid #0D47A1;">
            <div class="card-content">
                <h5 style="font-weight: 600; color: #333;"><i class="fas fa-search"></i> Pantau Laporan</h5>
                <p style="color: #666; font-size: 0.95rem; margin-bottom: 20px;">Masukkan kode tiket unik yang Anda dapatkan saat mengirim aspirasi untuk melihat status tindak lanjut.</p>
                
                <form id="trackForm">
                    <div class="input-field" style="margin-bottom: 5px;">
                        <input id="kode_tiket" name="kode_tiket" type="text" placeholder="Contoh: ASP-F7A9C2" style="text-transform: uppercase; font-weight: 600;" required>
                        <label for="kode_tiket">Kode Tiket Laporan</label>
                    </div>
                    <button class="btn green darken-2" type="submit" style="width: 100%; border-radius: 4px; font-weight: 600;">Cari Laporan</button>
                </form>

                <div id="resultTracking" style="display: none; margin-top: 30px; padding-top: 20px; border-top: 1px dashed #ccc;">
                    <h6 style="font-weight: 600; margin-bottom: 15px; color: #0D47A1;">Hasil Pelacakan:</h6>
                    <table class="bordered" style="font-size: 0.95rem;">
                        <tr>
                            <td style="font-weight: 600; width: 35%;">Kategori</td>
                            <td id="resKategori">-</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600;">Tanggal</td>
                            <td id="resTanggal">-</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600;">Status</td>
                            <td>
                                <span id="resStatus" class="white-text" style="padding: 3px 8px; border-radius: 4px; font-weight: 500; font-size: 0.85rem;">-</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<div id="loadingOverlay">
    <div class="loader"></div>
</div>

<style>
    #loadingOverlay {
        display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255, 255, 255, 0.7); z-index: 9999; justify-content: center; align-items: center;
    }
    .loader {
        border: 8px solid #f3f3f3; border-top: 8px solid #0D47A1; border-radius: 50%;
        width: 60px; height: 60px; animation: spin 1s linear infinite;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.FormSelect.init(document.querySelectorAll('select'));
        M.updateTextFields();

        const formAspirasi = document.getElementById('aspirasiForm');
        const formTrack = document.getElementById('trackForm');
        const overlay = document.getElementById('loadingOverlay');

        // --- HANDLER 1: AJAX Kirim Laporan & Tampilkan Kode Unik ---
        formAspirasi.addEventListener('submit', function(e) {
            e.preventDefault();
            overlay.style.display = 'flex';

            const formData = new FormData(formAspirasi);

            fetch('aspirasi.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    overlay.style.display = 'none';

                    if (data.success) {
                        // MODIFIKASI: Menampilkan SweetAlert berisi kode tiket penting agar dicatat pengguna
                        Swal.fire({
                            icon: 'success',
                            title: 'Aspirasi Terkirim!',
                            html: `<p>${data.message}</p>
                                   <div style="background:#e3f2fd; padding:15px; border-radius:6px; margin-top:15px;">
                                        <span style="font-size:0.9rem; color:#555; display:block;">KODE TIKET ANDA (Simpan/Foto):</span>
                                        <strong style="font-size:1.6rem; color:#0D47A1; letter-spacing:1px;">${data.ticket}</strong>
                                   </div>`,
                            allowOutsideClick: false,
                            confirmButtonText: 'Selesai & Salin Kode'
                        }).then(() => {
                            navigator.clipboard.writeText(data.ticket); // Otomatis salin kode ke clipboard HP/Laptop
                            location.reload();
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message });
                    }
                })
                .catch(err => {
                    overlay.style.display = 'none';
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan: ' + err });
                });
        });

        // --- HANDLER 2: AJAX Cari & Pantau Status Laporan ---
        formTrack.addEventListener('submit', function(e) {
            e.preventDefault();
            overlay.style.display = 'flex';

            const kode = document.getElementById('kode_tiket').value;
            const params = new URLSearchParams();
            params.append('action', 'track');
            params.append('kode_tiket', kode);

            fetch('aspirasi.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: params
                })
                .then(res => res.json())
                .then(data => {
                    overlay.style.display = 'none';
                    const resultDiv = document.getElementById('resultTracking');

                    if (data.success) {
                        // Isi data ke elemen tabel pemantau
                        document.getElementById('resKategori').innerText = data.data.kategori;
                        document.getElementById('resTanggal').innerText = data.data.tanggal;
                        
                        const badgeStatus = document.getElementById('resStatus');
                        badgeStatus.innerText = data.data.status;
                        badgeStatus.style.backgroundColor = data.data.color;

                        // Timbulkan/munculkan panel hasil ke layar
                        resultDiv.style.display = 'block';
                    } else {
                        resultDiv.style.display = 'none';
                        Swal.fire({ icon: 'error', title: 'Tidak Ditemukan', text: data.message });
                    }
                })
                .catch(err => {
                    overlay.style.display = 'none';
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Gagal memproses pelacakan: ' + err });
                });
        });
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>