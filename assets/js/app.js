// Toggle visibilitas kata sandi pada tombol ber-atribut [data-toggle-password]
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const targetId = button.getAttribute('data-toggle-password');
    const input = targetId ? document.getElementById(targetId) : null;
    const icon = button.querySelector('i');

    if (!input) {
        return;
    }

    button.addEventListener('click', () => {
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        if (icon) {
            icon.className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
        button.setAttribute('aria-pressed', String(!visible));
        button.setAttribute('aria-label', visible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    });
});
