import './bootstrap';
import './reorder';
import Swal from 'sweetalert2';

const DELETE_BUTTON_SELECTOR = '.js-delete-button';

function bindDeleteConfirmation() {
    document.addEventListener('click', async (event) => {
        const button = event.target.closest(DELETE_BUTTON_SELECTOR);

        if (!button) {
            return;
        }

        event.preventDefault();

        if (button.dataset.processing === 'true') {
            return;
        }

        const form = button.closest('form');

        if (!form) {
            console.error('Delete button form not found.');
            return;
        }

        const originalText = button.textContent.trim();
        const confirmTitle = button.dataset.confirmTitle || 'Are you sure?';
        const confirmText = button.dataset.confirmText || 'This action cannot be undone.';
        const confirmButtonText = button.dataset.confirmButtonText || 'Delete';
        const loadingText = button.dataset.loadingText || 'Processing...';

        const result = await Swal.fire({
            title: confirmTitle,
            text: confirmText,
            icon: 'warning',
            showCancelButton: true,
            focusCancel: true,
            reverseButtons: true,
            confirmButtonText,
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
        });

        if (!result.isConfirmed) {
            return;
        }

        button.dataset.processing = 'true';
        button.disabled = true;
        button.textContent = loadingText;

        form.submit();

        setTimeout(() => {
            button.disabled = false;
            button.dataset.processing = 'false';
            button.textContent = originalText;
        }, 10000);
    });
}

bindDeleteConfirmation();

window.Swal = Swal;