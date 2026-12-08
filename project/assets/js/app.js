// Interaksi kecil: konfirmasi hapus & flash message hilang otomatis.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-autohide]').forEach(function (el) {
        setTimeout(function () {
            el.classList.add('is-hidden');
        }, 4000);
    });
});
