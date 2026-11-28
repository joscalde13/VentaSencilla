function updateTotal(form) {
    const quantity = form.querySelector('[data-quantity]').value;
    const price = form.querySelector('[data-price]').value;
    const output = form.querySelector('[data-total]');
    const priceParts = /^(0|[1-9]\d{0,5})(?:\.(\d{1,2}))?$/.exec(price);
    const count = Number(quantity);

    if (!priceParts || !Number.isInteger(count) || count < 1 || count > 1000000) {
        output.textContent = 'Q0.00';
        return;
    }

    const cents = (Number(priceParts[1]) * 100 + Number((priceParts[2] || '').padEnd(2, '0'))) * count;
    output.textContent = `Q${(cents / 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

document.addEventListener('input', (event) => {
    const form = event.target.closest('[data-total-form]');
    if (form && event.target.matches('[data-quantity], [data-price]')) updateTotal(form);
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-total-form]').forEach(updateTotal);
});