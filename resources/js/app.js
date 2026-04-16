import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('confirm-modal');

    if (!modal) {
        return;
    }

    const titleElement = modal.querySelector('#confirm-modal-title');
    const messageElement = modal.querySelector('#confirm-modal-message');
    const cancelButton = modal.querySelector('[data-confirm-cancel]');
    const confirmButton = modal.querySelector('[data-confirm-accept]');
    const backdrop = modal.querySelector('[data-confirm-backdrop]');

    let pendingForm = null;

    const openModal = (form) => {
        pendingForm = form;

        const title = form.getAttribute('data-confirm-title') || 'Confirm action';
        const message = form.getAttribute('data-confirm-message') || 'Are you sure you want to continue?';
        const buttonLabel = form.getAttribute('data-confirm-button') || 'Continue';

        titleElement.textContent = title;
        messageElement.textContent = message;
        confirmButton.textContent = buttonLabel;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        cancelButton.focus();
    };

    const closeModal = () => {
        pendingForm = null;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                delete form.dataset.confirmed;
                return;
            }

            event.preventDefault();
            openModal(form);
        });
    });

    confirmButton.addEventListener('click', () => {
        if (!pendingForm) {
            closeModal();
            return;
        }

        pendingForm.dataset.confirmed = 'true';
        pendingForm.requestSubmit();
        closeModal();
    });

    cancelButton.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
