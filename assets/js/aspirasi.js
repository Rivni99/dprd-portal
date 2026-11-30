document.addEventListener('DOMContentLoaded', function() {
    // Init select
    var elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);

    // Update semua label floating
    M.updateTextFields();

    // Loading overlay saat submit
    const form = document.getElementById('aspirasiForm');
    const overlay = document.getElementById('loadingOverlay');

    form.addEventListener('submit', function() {
        overlay.style.display = 'flex';
        form.querySelectorAll('input, textarea, select, button').forEach(el => {
            el.disabled = true;
        });
    });
});
