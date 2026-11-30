<?php
// Jalankan sekali untuk memastikan semua tabel dan kolom tersedia

require __DIR__ . '/db.php';

try {
    echo "<pre>";
    echo "🚀 Memeriksa struktur database 'dprd_portal'...\n";

    // ==== FUNGSI BANTU ====
    function tableExists($pdo, $table)
    {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        return $stmt->rowCount() > 0;
    }

    function columnExists($pdo, $table, $column)
    {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
        $stmt->execute([$column]);
        return $stmt->rowCount() > 0;
    }

    // ==== 1. USERS ====
    if (!tableExists($pdo, 'users')) {
        $pdo->exec("
            CREATE TABLE users (
              id INT AUTO_INCREMENT PRIMARY KEY,
              username VARCHAR(100) NOT NULL UNIQUE,
              password VARCHAR(255) NOT NULL,
              role ENUM('admin','petugas') NOT NULL,
              nama VARCHAR(200) DEFAULT NULL,
              created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;
        ");
        echo "✅ Tabel 'users' dibuat.\n";

        // Insert default admin & petugas
        $pdo->exec("
            INSERT INTO users (username, password, role, nama) VALUES
            ('admin',  '$2y$10$e0NR9wQ1k3s1mI6oBc8pE.2rcQh2kzE1kQ6S/dZg4zF7b1a9G6z6e', 'admin', 'Admin DPRD'),
            ('petugas','$2y$10$kzD7m2uH1qJ5uH8xR4oWmeLQmJQe7G3uW0p2d/n5zE1Q7l0fF8Y4C', 'petugas', 'Petugas DPRD');
        ");
        echo "👤 Data admin & petugas dimasukkan.\n";
    } else {
        echo "✔️ Tabel 'users' sudah ada.\n";
    }

    // ==== 2. INFORMASI ====
    if (!tableExists($pdo, 'informasi')) {
        $pdo->exec("
            CREATE TABLE informasi (
              id INT AUTO_INCREMENT PRIMARY KEY,
              judul VARCHAR(255) NOT NULL,
              isi MEDIUMTEXT NOT NULL,
              kategori VARCHAR(100) DEFAULT 'Umum',
              gambar VARCHAR(255) DEFAULT NULL,
              prioritas TINYINT NOT NULL DEFAULT 3,
              published_by INT DEFAULT NULL,
              created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
              updated_at DATETIME DEFAULT NULL,
              FOREIGN KEY (published_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB;
        ");
        echo "✅ Tabel 'informasi' dibuat.\n";
    } else {
        echo "✔️ Tabel 'informasi' sudah ada.\n";
    }

    // ==== 3. ASPIRASI ====
    if (!tableExists($pdo, 'aspirasi')) {
        $pdo->exec("
            CREATE TABLE aspirasi (
              id INT AUTO_INCREMENT PRIMARY KEY,
              nama VARCHAR(150) NOT NULL,
              kontak VARCHAR(150) DEFAULT NULL,
              kategori VARCHAR(100) DEFAULT 'Umum',
              pesan TEXT NOT NULL,
              prioritas TINYINT NOT NULL DEFAULT 3,
              status ENUM('baru','proses','selesai') DEFAULT 'baru',
              created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;
        ");
        echo "✅ Tabel 'aspirasi' dibuat.\n";
    } else {
        echo "✔️ Tabel 'aspirasi' sudah ada.\n";
    }

    // ==== 4. KOMENTAR ====
    if (!tableExists($pdo, 'komentar')) {
        $pdo->exec("
            CREATE TABLE komentar (
              id INT AUTO_INCREMENT PRIMARY KEY,
              informasi_id INT NOT NULL,
              nama VARCHAR(150) NOT NULL,
              pesan TEXT NOT NULL,
              created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
              FOREIGN KEY (informasi_id) REFERENCES informasi(id) ON DELETE CASCADE
            ) ENGINE=InnoDB;
        ");
        echo "✅ Tabel 'komentar' dibuat.\n";
    } else {
        echo "✔️ Tabel 'komentar' sudah ada.\n";
    }

    // ==== 5. PENGUMUMAN ====
    if (!tableExists($pdo, 'pengumuman')) {
        $pdo->exec("
            CREATE TABLE pengumuman (
              id INT AUTO_INCREMENT PRIMARY KEY,
              judul VARCHAR(255) NOT NULL,
              isi TEXT NOT NULL,
              prioritas INT DEFAULT 3,
              created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
              published_by INT DEFAULT NULL,
              FOREIGN KEY (published_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB;
        ");
        echo "✅ Tabel 'pengumuman' dibuat.\n";

        // Tambahkan contoh data
        $pdo->exec("
            INSERT INTO pengumuman (judul, isi, prioritas, published_by) VALUES
            ('Rapat Paripurna DPRD Minahasa', 'Rapat paripurna akan dilaksanakan pada tanggal 10 November di ruang sidang utama DPRD Minahasa.', 5, 1),
            ('Sosialisasi Peraturan Daerah', 'DPRD akan melakukan sosialisasi Perda terbaru terkait pengelolaan sampah.', 4, 2),
            ('Pemberitahuan Pemeliharaan Sistem', 'Sistem informasi DPRD akan mengalami pemeliharaan pada tanggal 12 November pukul 22.00 - 24.00.', 3, 1);
        ");
        echo "📢 Data contoh pengumuman ditambahkan.\n";
    } else {
        echo "✔️ Tabel 'pengumuman' sudah ada.\n";
    }

    echo "\n✅ Semua tabel sudah diperiksa dan sinkron.\n";
    echo "</pre>";
} catch (Exception $e) {
    echo "<pre>❌ Terjadi kesalahan: " . $e->getMessage() . "</pre>";
}
