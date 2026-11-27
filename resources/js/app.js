/**
 * RS Sehat Sentosa — Portal App JS
 * Handles delivery address toggle for pharmacy checkout.
 */
document.querySelectorAll('[data-address-toggle]').forEach((select) => {
    const targetSelector = select.dataset.addressToggle;
    const address = document.querySelector(targetSelector);
    if (!address) return;

    const input = address.querySelector('input');

    const update = () => {
        const isDelivery = select.value === 'delivery';
        address.style.display = isDelivery ? '' : 'none';
        if (input) {
            input.required = isDelivery;
            if (!isDelivery) input.value = '';
        }
    };

    select.addEventListener('change', update);
    update();
});
