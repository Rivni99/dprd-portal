// === DASHBOARD.JS ===
$(document).ready(function () {
    // Inisialisasi DataTable
    $("#tabelData").DataTable();

    // Chart Statistik
    const ctx = document.getElementById('chartStatistik');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Berita', 'Aspirasi', 'Dokumen'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [15, 9, 6],
                    borderWidth: 1,
                    backgroundColor: ['#1e88e5', '#43a047', '#fdd835']
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});
