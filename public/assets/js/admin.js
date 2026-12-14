document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const isHidden = document.body.classList.toggle('admin-sidebar-hidden');
        button.setAttribute('aria-expanded', String(!isHidden));
        button.setAttribute('aria-label', isHidden ? 'Tampilkan sidebar admin' : 'Sembunyikan sidebar admin');
    });
});
