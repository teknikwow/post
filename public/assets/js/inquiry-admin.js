const quoteItems = document.querySelector('[data-quote-items]');
const addQuoteItem = document.querySelector('[data-add-quote-item]');
const quoteTemplate = document.querySelector('#quote-item-template');

if (quoteItems && addQuoteItem && quoteTemplate) {
    let nextIndex = quoteItems.querySelectorAll('[data-quote-item]').length;

    addQuoteItem.addEventListener('click', () => {
        const itemMarkup = quoteTemplate.innerHTML.replace(/__INDEX__/g, String(nextIndex));
        quoteItems.insertAdjacentHTML('beforeend', itemMarkup);
        nextIndex += 1;
    });

    quoteItems.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-quote-item]');
        if (!removeButton) {
            return;
        }
        if (quoteItems.querySelectorAll('[data-quote-item]').length <= 1) {
            return;
        }
        removeButton.closest('[data-quote-item]').remove();
    });

    quoteItems.addEventListener('change', (event) => {
        const picker = event.target.closest('[data-product-picker]');
        if (!picker || picker.value === '') {
            return;
        }

        const option = picker.selectedOptions[0];
        const item = picker.closest('[data-quote-item]');
        const description = item.querySelector('[data-quote-description]');
        const price = item.querySelector('[data-quote-price]');
        const preview = item.querySelector('[data-product-preview]');

        description.value = option.dataset.name;
        price.value = option.dataset.unitPrice;
        preview.querySelector('img').src = option.dataset.image;
        preview.querySelector('img').alt = `Foto ${option.dataset.name}`;
        preview.querySelector('[data-product-preview-name]').textContent = option.dataset.name;
        preview.hidden = false;
    });
}
