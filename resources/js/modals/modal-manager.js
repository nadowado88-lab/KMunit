// Modal Management - Base functionality

function setupUploadModal() {
    const uploadBtn = document.querySelector('.upload-btn');
    const uploadModal = document.getElementById('uploadModal');
    const closeModalBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const browseBtn = document.getElementById('browseBtn');
    const fileInput = document.getElementById('file-input');

    if (!uploadModal) {
        console.error('uploadModal element not found');
        return;
    }

    console.log('Setting up upload modal');

    if (uploadBtn && uploadModal) {
        uploadBtn.addEventListener('click', () => {
            console.log('Upload button clicked');
            uploadModal.style.display = 'flex';
            // Reset file input on modal open
            if (fileInput) {
                fileInput.value = '';
            }
        });
    }

    if (closeModalBtn && uploadModal) {
        closeModalBtn.addEventListener('click', () => {
            console.log('Close button clicked');
            uploadModal.style.display = 'none';
        });
    }

    if (cancelBtn && uploadModal) {
        cancelBtn.addEventListener('click', () => {
            console.log('Cancel button clicked');
            uploadModal.style.display = 'none';
        });
    }

    if (browseBtn && fileInput) {
        browseBtn.addEventListener('click', () => {
            console.log('Browse button clicked');
            fileInput.click();
        });
    }

    if (uploadModal) {
        uploadModal.addEventListener('click', (e) => {
            if (e.target === uploadModal) {
                console.log('Backdrop clicked');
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
