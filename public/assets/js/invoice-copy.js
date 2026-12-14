(() => {
    const button = document.querySelector('[data-copy-invoice]');
    if (!button) return;

    const invoiceNumber = button.dataset.invoiceNumber;
    const status = document.querySelector('[data-invoice-copy-status]');

    const copyWithFallback = (text) => {
        const input = document.createElement('textarea');
        input.value = text;
        input.setAttribute('readonly', '');
        input.style.position = 'fixed';
        input.style.left = '-9999px';
        document.body.appendChild(input);
        input.select();
        const copied = document.execCommand('copy');
        input.remove();
        return copied;
    };

    button.addEventListener('click', async () => {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(invoiceNumber);
            } else if (!copyWithFallback(invoiceNumber)) {
                throw new Error('Clipboard access was denied.');
            }

            status.textContent = 'Nomor invoice berhasil disalin.';
        } catch {
            status.textContent = 'Tidak dapat menyalin otomatis. Silakan salin nomor invoice secara manual.';
        }
    });
})();
