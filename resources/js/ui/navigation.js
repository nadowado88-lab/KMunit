// Sidebar Navigation and Filtering

function applyFilter(filterValue) {
    console.log('Applying filter:', filterValue);
    const documents = document.querySelectorAll('.doc');
    const heading = document.querySelector('.documents h2');
    
    const filterLabels = {
        'all': 'All Documents',
        'recent': 'Recent Documents',
        'starred': 'Starred Documents',
        'trash': 'Trash',
        'projects': 'Projects Folder',
        'contracts': 'Contracts Folder',
        'invoices': 'Invoices Folder',
        'reports': 'Reports Folder'
    };
    
    if (heading) {
        heading.textContent = filterLabels[filterValue] || 'All Documents';
    }
    
    let visibleCount = 0;
    documents.forEach(doc => {
        const tags = doc.getAttribute('data-tags') || '';
        const shouldShow = filterValue === 'all' || tags.includes(filterValue);
        
        if (shouldShow) {
            doc.classList.remove('hidden');
            visibleCount++;
            console.log('Showing:', doc.querySelector('p')?.textContent);
        } else {
            doc.classList.add('hidden');
            console.log('Hiding:', doc.querySelector('p')?.textContent);
        }
    });
    console.log('Total visible documents:', visibleCount);
}

// Setup navigation button listeners
function setupNavButtons() {
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const filterValue = this.getAttribute('data-filter');
            
            document.querySelectorAll('.nav-btn').forEach(b => {
                b.classList.remove('active');
            });
            this.classList.add('active');
            
            applyFilter(filterValue);
            e.preventDefault();
        });
    });
}

// Export functions
window.applyFilter = applyFilter;
window.setupNavButtons = setupNavButtons;
