// Modal Management - Base functionality

function setupUploadModal() {
    const uploadBtn = document.querySelector('.upload-btn');
    const uploadModal = document.getElementById('uploadModal');
    const closeModalBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const browseBtn = document.getElementById('browseBtn');
    const fileInput = document.getElementById('file-input');

    if (uploadBtn && uploadModal) {
        uploadBtn.addEventListener('click', () => {
            uploadModal.style.display = 'flex';
        });
    }

    if (closeModalBtn && uploadModal) {
        closeModalBtn.addEventListener('click', () => {
            uploadModal.style.display = 'none';
        });
    }

    if (cancelBtn && uploadModal) {
        cancelBtn.addEventListener('click', () => {
            uploadModal.style.display = 'none';
        });
    }

    if (browseBtn && fileInput) {
        browseBtn.addEventListener('click', () => {
            fileInput.click();
        });
    }

    if (uploadModal) {
        uploadModal.addEventListener('click', (e) => {
            if (e.target === uploadModal) {
                uploadModal.style.display = 'none';
            }
        });
    }
}

// Generic modal close handler
function closeModalOnBackdropClick(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    }
}

// Export functions
window.setupUploadModal = setupUploadModal;
window.closeModalOnBackdropClick = closeModalOnBackdropClick;
