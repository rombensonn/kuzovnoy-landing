document.addEventListener('DOMContentLoaded', () => {
    const serviceSelect = document.querySelector('#service');
    const estimateService = document.querySelector('#estimate-service');
    const form = document.querySelector('#lead-form');

    const syncService = (selectedService) => {
        if (!selectedService) {
            return;
        }

        if (serviceSelect) {
            serviceSelect.value = selectedService;
        }

        if (estimateService) {
            estimateService.textContent = selectedService;
        }
    };

    document.addEventListener('click', (event) => {
        const serviceLink = event.target.closest?.('[data-service]');
        if (!serviceLink) {
            return;
        }

        const selectedService = serviceLink.getAttribute('data-service') || '';

        syncService(selectedService);

        window.setTimeout(() => {
            form?.querySelector('#name')?.focus({ preventScroll: true });
        }, 400);
    });

    serviceSelect?.addEventListener('change', () => {
        syncService(serviceSelect.value);
    });

    const phone = document.querySelector('#phone');
    phone?.addEventListener('input', () => {
        phone.value = phone.value.replace(/[^\d\s()+-]/g, '').slice(0, 24);
    });
});
