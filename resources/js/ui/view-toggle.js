// View Mode Toggle (Grid/List)

let currentViewMode = localStorage.getItem('docViewMode') || 'grid'; // 'grid' or 'list'

function initializeViewMode() {
    // Set initial view mode from localStorage
    const savedMode = localStorage.getItem('docViewMode') || 'grid';
    const docGrid = document.querySelector('.doc-grid');
    const gridBtn = document.querySelector('.view-toggle-btn[data-view="grid"]');
    const listBtn = document.querySelector('.view-toggle-btn[data-view="list"]');
    
    if (docGrid) {
        if (savedMode === 'list') {
            docGrid.classList.add('list-view');
            if (listBtn) listBtn.classList.add('active');
            if (gridBtn) gridBtn.classList.remove('active');
        } else {
            docGrid.classList.remove('list-view');
            if (gridBtn) gridBtn.classList.add('active');
            if (listBtn) listBtn.classList.remove('active');
        }
    }
}

function toggleViewMode(mode) {
    console.log('Toggling view mode to:', mode);
    currentViewMode = mode;
    
    // Save preference to localStorage
    localStorage.setItem('docViewMode', mode);
    
    const docGrid = document.querySelector('.doc-grid');
    
    if (!docGrid) {
        console.error('doc-grid element not found');
        return;
    }
    
    const gridBtn = document.querySelector('.view-toggle-btn[data-view="grid"]');
    const listBtn = document.querySelector('.view-toggle-btn[data-view="list"]');
    
    if (gridBtn) gridBtn.classList.remove('active');
    if (listBtn) listBtn.classList.remove('active');
    
    if (mode === 'list') {
        console.log('Switching to list view');
        docGrid.classList.add('list-view');
        if (listBtn) listBtn.classList.add('active');
    } else {
        console.log('Switching to grid view');
        docGrid.classList.remove('list-view');
        if (gridBtn) gridBtn.classList.add('active');
    }
}

// Export functions
window.toggleViewMode = toggleViewMode;
window.initializeViewMode = initializeViewMode;
