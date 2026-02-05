// Search and Filter Functionality

function setupSearchFilter() {
    const searchInput = document.querySelector('.top-bar input[type="text"]');
    const fileTypeFilter = document.querySelector('.top-bar select.filter');
    const docs = document.querySelectorAll('.doc-grid .doc');

    function applyFilters() {
        const searchTerm = (searchInput ? searchInput.value.toLowerCase() : '');
        const selectedFileType = fileTypeFilter ? fileTypeFilter.value : 'All Files';

        docs.forEach(doc => {
            const docName = doc.querySelector('p') ? doc.querySelector('p').textContent.toLowerCase() : '';
            const docFileType = doc.querySelector('small') ? doc.querySelector('small').textContent : '';
            
            const searchMatch = docName.includes(searchTerm);

            let fileTypeMatch = true;
            if (selectedFileType !== 'All Files') {
                fileTypeMatch = docFileType.includes(selectedFileType);
            }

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
}

// Export functions
window.setupSearchFilter = setupSearchFilter;
