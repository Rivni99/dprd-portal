// === BERITA.JS ===

// Filter berita berdasarkan kategori atau prioritas
$(document).ready(function () {
    $("#filter-berita").on("change", function () {
        const kategori = $(this).val().toLowerCase();
        $(".berita-item").each(function () {
            const itemKategori = $(this).data("kategori").toLowerCase();
            if (kategori === "semua" || itemKategori === kategori) {
                $(this).fadeIn();
            } else {
                $(this).fadeOut();
            }
        });
    });
});

// Pencarian berita
$("#search-berita").on("keyup", function () {
    const value = $(this).val().toLowerCase();
    $(".berita-item").filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});

// Klik berita
$(".berita-item").on("click", function () {
    const id = $(this).data("id");
    window.location.href = "berita-detail.php?id=" + id;
});
