// === MAIN.JS ===
// Inisialisasi komponen Materialize & AOS
document.addEventListener("DOMContentLoaded", function() {
  // Navbar mobile
  const elems = document.querySelectorAll('.sidenav');
  M.Sidenav.init(elems);
  
  // Scroll animasi AOS
  AOS.init({
    duration: 800,
    once: true
  });
});

// Smooth scroll ke anchor link
$(document).on('click', 'a[href^="#"]', function(e) {
  e.preventDefault();
  const target = this.hash;
  $('html, body').animate({
    scrollTop: $(target).offset().top - 70
  }, 800);
});

// Logout konfirmasi global
function confirmLogout() {
  Swal.fire({
    title: "Keluar dari sistem?",
    text: "Anda yakin ingin logout sekarang?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Ya, Logout",
    cancelButtonText: "Batal",
    confirmButtonColor: "#d33"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "logout.php";
    }
  });
}
