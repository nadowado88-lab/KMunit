// Helper Functions and Event Listeners Setup

let globalClickListenerAttached = false;

// Attach event listeners to action buttons - GLOBAL STAR FUNCTION
function attachActionListeners(container) {
    // Only attach the global listener ONCE to avoid duplicate listeners
    if (globalClickListenerAttached) {
        console.log('Global click listener already attached, skipping');
        return;
    }
    
    console.log('attachActionListeners: Setting up global click listener on document');
    globalClickListenerAttached = true;
    
    // Use event delegation on document for star buttons and more buttons
    document.addEventListener('click', function(e) {
        console.log('Document click detected, target:', e.target);
        
        // Handle more button clicks FIRST - stops propagation
        const moreBtn = e.target.closest('.more-btn');
        if (moreBtn) {
            console.log('More button clicked!', moreBtn);
            e.preventDefault();
            e.stopPropagation();
            if (typeof toggleMoreActions === 'function') {
                console.log('Calling toggleMoreActions function');
                toggleMoreActions(moreBtn);
            } else {
                console.error('toggleMoreActions function not found');
            }
            return false;
        }
        
        // Handle star button clicks
        const starBtn = e.target.closest('.doc-star-btn');
        if (starBtn) {
            console.log('Star button clicked!', starBtn);
            e.preventDefault();
            e.stopPropagation();
            if (typeof handleStar === 'function') {
                console.log('Calling handleStar function');
                handleStar(starBtn);
            } else {
                console.error('handleStar function not found');
            }
            return false;
        }
    }, false); // Use bubble phase for more reliable event capture
}

// Initialize starred documents on page load - GLOBAL INITIALIZATION FOR BOTH VIEWS
function initStarredDocuments() {
    document.querySelectorAll('.doc').forEach(doc => {
        const tags = doc.getAttribute('data-tags') || '';
        const starBtn = doc.querySelector('.doc-star-btn');
        
        if (starBtn) {
            if (tags.includes('starred')) {
                doc.classList.add('starred');
                starBtn.classList.add('starred');
                starBtn.title = 'Remove from starred';
            } else {
                doc.classList.remove('starred');
                starBtn.classList.remove('starred');
                starBtn.title = 'Add to starred';
            }
        }
    });
}

// Auto-collapse sidebar on mobile view
function autoCollapseSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (!sidebar) return;
    
    // Check if screen width is 768px or less (mobile view)
    if (window.innerWidth <= 768) {
        sidebar.classList.add('collapsed');
    } else {
        sidebar.classList.remove('collapsed');
    }
}

// Toggle sidebar on mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('collapsed');
    }
}

// Listen for window resize and auto-collapse sidebar
window.addEventListener('resize', autoCollapseSidebar);

// Auto-collapse sidebar on page load
document.addEventListener('DOMContentLoaded', autoCollapseSidebar);

// Generic modal close function
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// Initialize all features
function initializeApp() {
    // Initialize dark mode from saved preference
    initDarkMode();
    
    // Sync visual starred state
    initStarredDocuments();
    
    // Initialize view mode from saved preference
    if (typeof initializeViewMode === 'function') {
        initializeViewMode();
    }
    
    // Setup UI components
    setupNavButtons();
    setupDropdownOutsideClick();
    setupDragDrop();
    setupSearchFilter();
    
    // Setup modals
    setupUploadModal();
    setupSettingsModalBackdrop();
    setupLogoutModalBackdrop();
    
    // Setup folders
    initFolderNewButton();
    setupFolderModalBackdrop();
    setupFolderKeypress();
    setupFolderModalButtons();
    
    // Attach event listeners to documents - ONCE with event delegation on document
    const docGrid = document.querySelector('.doc-grid');
    if (docGrid) {
        attachActionListeners(docGrid);
    } else {
        console.error('initializeApp: .doc-grid element not found, but attaching global listeners anyway');
        attachActionListeners(null); // Still set up global listeners
    }
    
    // Load uploaded documents and re-initialize starred state
    if (typeof loadDocuments === 'function') {
        loadDocuments();
        // Re-initialize starred documents after they load
        setTimeout(() => {
            initStarredDocuments();
        }, 500);
    }
}

// Export functions
window.attachActionListeners = attachActionListeners;
window.initializeApp = initializeApp;
window.initStarredDocuments = initStarredDocuments;
window.toggleSidebar = toggleSidebar;
window.autoCollapseSidebar = autoCollapseSidebar;
window.closeModal = closeModal;
