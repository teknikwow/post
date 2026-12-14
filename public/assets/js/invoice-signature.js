(() => {
    const form = document.querySelector('[data-signature-form]');
    if (!form) return;

    const canvas = form.querySelector('canvas');
    const context = canvas.getContext('2d');
    const signatureInput = form.querySelector('[data-signature-input]');
    const clearButton = form.querySelector('[data-signature-clear]');
    const submitButton = form.querySelector('[data-signature-submit]');
    const status = form.querySelector('[data-signature-status]');
    let drawing = false;
    let hasSignature = false;
    let lastPoint = null;

    context.lineWidth = 3;
    context.lineCap = 'round';
    context.lineJoin = 'round';
    context.strokeStyle = '#172321';

    const pointFromEvent = (event) => {
        const bounds = canvas.getBoundingClientRect();
        return {
            x: (event.clientX - bounds.left) * canvas.width / bounds.width,
            y: (event.clientY - bounds.top) * canvas.height / bounds.height,
        };
    };

    canvas.addEventListener('pointerdown', (event) => {
        drawing = true;
        canvas.setPointerCapture(event.pointerId);
        lastPoint = pointFromEvent(event);
    });

    canvas.addEventListener('pointermove', (event) => {
        if (!drawing) return;
        const point = pointFromEvent(event);
        if (Math.hypot(point.x - lastPoint.x, point.y - lastPoint.y) < 1) return;
        context.beginPath();
        context.moveTo(lastPoint.x, lastPoint.y);
        context.lineTo(point.x, point.y);
        context.stroke();
        lastPoint = point;
        hasSignature = true;
        submitButton.disabled = false;
        status.textContent = 'Tanda tangan siap disimpan.';
    });

    const stopDrawing = () => {
        drawing = false;
        lastPoint = null;
    };
    canvas.addEventListener('pointerup', stopDrawing);
    canvas.addEventListener('pointercancel', stopDrawing);
    canvas.addEventListener('lostpointercapture', stopDrawing);

    clearButton.addEventListener('click', () => {
        context.clearRect(0, 0, canvas.width, canvas.height);
        signatureInput.value = '';
        hasSignature = false;
        submitButton.disabled = true;
        status.textContent = 'Gambar tanda tangan di area di atas.';
    });

    form.addEventListener('submit', (event) => {
        if (!hasSignature) {
            event.preventDefault();
            status.textContent = 'Gambar tanda tangan sebelum menyimpan persetujuan.';
            return;
        }

        signatureInput.value = canvas.toDataURL('image/png');
    });
})();
