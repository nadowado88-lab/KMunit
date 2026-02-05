document.addEventListener('DOMContentLoaded', function() {
    const navButtons = document.querySelectorAll('.nav-btn');
    const docs = document.querySelectorAll('.doc-grid .doc');
    const title = document.querySelector('.documents h2');

    if (!navButtons.length || !docs.length || !title) {
        return;
    }

    navButtons.forEach(button => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter || 'all';

            // Remove active from all buttons
            navButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            // Update title
            title.textContent = button.textContent;

            // Filter documents
            docs.forEach(doc => {
                const tags = (doc.dataset.tags || '').split(' ');

                if (filter === 'all' || tags.includes(filter)) {
                    doc.style.display = '';
                } else {
                    doc.style.display = 'none';
                }
            });
        });
    });

    // Modal functionality
    const uploadBtn = document.querySelector('.upload-btn');
    const uploadModal = document.getElementById('uploadModal');
    const closeModalBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const browseBtn = document.getElementById('browseBtn');
    const fileInput = document.getElementById('file-input');
    const dropZone = document.getElementById('dropZone');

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

    // Drag and drop functionality
    if (dropZone) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.remove('drag-over');
            });
        });
    }

    // Close modal when clicking backdrop
    if (uploadModal) {
        uploadModal.addEventListener('click', (e) => {
            if (e.target === uploadModal) {
                uploadModal.style.display = 'none';
            }
        });
    }

    // Top bar search and filter functionality
    const searchInput = document.querySelector('.top-bar input[type="text"]');
    const fileTypeFilter = document.querySelector('.top-bar select.filter');

    function applyFilters() {
        const searchTerm = (searchInput ? searchInput.value.toLowerCase() : '');
        const selectedFileType = fileTypeFilter ? fileTypeFilter.value : 'All Files';

        docs.forEach(doc => {
            const docName = doc.querySelector('p') ? doc.querySelector('p').textContent.toLowerCase() : '';
            const docFileType = doc.querySelector('small') ? doc.querySelector('small').textContent : '';
            
            // Check search match
            const searchMatch = docName.includes(searchTerm);

            // Check file type match
            let fileTypeMatch = true;
            if (selectedFileType !== 'All Files') {
                fileTypeMatch = docFileType.includes(selectedFileType);
            }

            // Show or hide based on both filters
            if (searchMatch && fileTypeMatch) {
                doc.style.display = '';
            } else {
                doc.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (fileTypeFilter) {
        fileTypeFilter.addEventListener('change', applyFilters);
    }
});