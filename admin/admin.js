document.querySelectorAll('form.js-delete').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        const ok = confirm('Удалить этот элемент? Действие необратимо.');
        if (!ok) {
            event.preventDefault();
        }
    });
});

const banner = document.querySelector('.js-banner');
if (banner) {
    setTimeout(function () {
        banner.style.transition = 'opacity 0.4s ease';
        banner.style.opacity = '0';
        setTimeout(function () { banner.remove(); }, 400);
    }, 2500);
}