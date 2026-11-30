<?php
// config/functions.php

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// PERBAIKAN: Menyelaraskan skala bobot prioritas menjadi 6 tingkatan (6 tertinggi, 1 terendah)
function priority_label($p) {
    $p = (int)$p;
    switch($p) {
        case 6: return ['6 :Darurat', '#c62828'];       // Merah
        case 5: return ['5 :Kebijakan', '#e65100'];     // Oranye Tua
        case 4: return ['4 :Kegiatan', '#ff8f00'];      // Oranye
        case 3: return ['3 :Sosialisasi', '#f9a825'];    // Kuning
        case 2: return ['2 :Pengumuman', '#2e7d32'];    // Hijau
        case 1: return ['1 :Umum', '#616161'];          // Abu-abu
        default: return ['Arsip', '#757575'];
    }
}

// PERBAIKAN: Memisahkan nilai bobot agar ke-6 kategori memiliki prioritas yang unik dan akurat
function auto_priority_from_category($kategori) {
    // Memastikan teks seragam (Huruf kapital di awal kata)
    $kategori_clean = ucfirst(strtolower(trim($kategori)));
    
    $map = [
        'Darurat'     => 6,
        'Kebijakan'   => 5,
        'Kegiatan'    => 4,
        'Sosialisasi' => 3,
        'Pengumuman'  => 2,
        'Umum'        => 1,
    ];
    return $map[$kategori_clean] ?? 1;
}
?>