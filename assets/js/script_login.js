// === LOGIN.JS ===
$("#formLogin").on("submit", function (e) {
    const user = $("#username").val();
    const pass = $("#password").val();

    if (!user || !pass) {
        e.preventDefault();
        Swal.fire({
            icon: "warning",
            title: "Login Gagal",
            text: "Username dan password harus diisi."
        });
    }
});

// Konfirmasi logout
$("#btnLogout").on("click", function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Yakin Logout?",
        text: "Anda akan keluar dari sistem!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, logout",
        cancelButtonText: "Batal",
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "logout.php";
        }
    });
});
