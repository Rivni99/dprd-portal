// === HOMEPAGE.JS ===

// Animasi Hero
$(document).ready(function () {
    $(".hero h1").addClass("fade-in");
    $(".hero p").delay(300).queue(function (next) {
        $(this).addClass("fade-in");
        next();
    });
});

// Slider berita otomatis
let slideIndex = 0;
function autoSlide() {
    const slides = $(".berita-card");
    slides.hide();
    slideIndex++;
    if (slideIndex > slides.length) slideIndex = 1;
    slides.eq(slideIndex - 1).fadeIn(700);
    setTimeout(autoSlide, 5000);
}
$(document).ready(autoSlide);

// Scroll animasi
$(window).on('scroll', function () {
    if ($(this).scrollTop() > 100) {
        $('nav').addClass('scrolled');
    } else {
        $('nav').removeClass('scrolled');
    }
});
