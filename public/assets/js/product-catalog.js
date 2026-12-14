const purchasePriceInput = document.querySelector('#product-purchase-price');
const markedUpPrice = document.querySelector('#product-marked-up-price');

if (purchasePriceInput && markedUpPrice) {
    const formatter = new Intl.NumberFormat('id-ID');

    const updateMarkedUpPrice = () => {
        const value = purchasePriceInput.value.trim();
        if (value === '') {
            const currentPrice = markedUpPrice.dataset.currentPrice;
            markedUpPrice.textContent = currentPrice === ''
                ? markedUpPrice.dataset.placeholder
                : `Rp ${formatter.format(Number(currentPrice))}`;
            return;
        }

        if (!/^\d+$/.test(value) || Number(value) > 869565217391) {
            markedUpPrice.textContent = 'Harga beli tidak valid.';
            return;
        }

        const purchasePrice = Number(value);
        const salePrice = Math.floor((purchasePrice * 115 + 50) / 100);
        markedUpPrice.textContent = `Rp ${formatter.format(salePrice)}`;
    };

    purchasePriceInput.addEventListener('input', updateMarkedUpPrice);
    updateMarkedUpPrice();
}
