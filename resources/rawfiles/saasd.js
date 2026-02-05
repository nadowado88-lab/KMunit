// More Actions Dropdown Functionality
function toggleMoreActions(btn) {
    const dropdown = btn.closest('.doc-actions').querySelector('.more-actions-dropdown');
    const isActive = dropdown.classList.contains('active');
    
    // Close all other dropdowns
    document.querySelectorAll('.more-actions-dropdown.active').forEach(d => {
        if (d !== dropdown) {
            d.classList.remove('active');
        }
    });
    
    // Toggle current dropdown
    if (isActive) {
        dropdown.classList.remove('active');
    } else {
        dropdown.classList.add('active');
    }
}

// View toggle functionality
let currentViewMode = 'grid'; // 'grid' or 'list'

function toggleViewMode(mode) {
    console.log('Toggling view mode to:', mode);
    currentViewMode = mode;
    const docGrid = document.querySelector('.doc-grid');
    
    if (!docGrid) {
        console.error('doc-grid element not found');
        return;
    }
    
    // Update button active state
    const gridBtn = document.querySelector('.view-toggle-btn[data-view="grid"]');
    const listBtn = document.querySelector('.view-toggle-btn[data-view="list"]');
    
    if (gridBtn) gridBtn.classList.remove('active');
    if (listBtn) listBtn.classList.remove('active');
    
    // Toggle layout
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

// Make functions globally accessible
window.toggleViewMode = toggleViewMode;

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.doc-actions')) {
        document.querySelectorAll('.more-actions-dropdown.active').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
    }
});

// Action handlers
let currentDocName = '';

function handleRename(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('renameInput').value = currentDocName;
    document.getElementById('renameModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function closeRenameModal() {
    document.getElementById('renameModal').style.display = 'none';
}

function confirmRename() {
    const newName = document.getElementById('renameInput').value;
    if (newName.trim()) {
        alert('Document renamed from "' + currentDocName + '" to "' + newName + '"');
        closeRenameModal();
    } else {
        alert('Please enter a name');
    }
}

function handleMoveFolder(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('folderSelect').value = '';
    document.getElementById('moveFolderModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function closeMoveFolderModal() {
    document.getElementById('moveFolderModal').style.display = 'none';
}

function confirmMoveFolder() {
    const folder = document.getElementById('folderSelect').value;
    if (folder) {
        alert('Document "' + currentDocName + '" moved to "' + folder + '"');
        closeMoveFolderModal();
    } else {
        alert('Please select a folder');
    }
}

function handleUnstar(btn) {
    const docName = btn.closest('.doc').querySelector('p').textContent;
    alert('Document "' + docName + '" removed from starred');
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function handleDuplicate(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('duplicateInput').value = currentDocName + ' (Copy)';
    document.getElementById('duplicateModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function closeDuplicateModal() {
    document.getElementById('duplicateModal').style.display = 'none';
}

function confirmDuplicate() {
    const newName = document.getElementById('duplicateInput').value;
    if (newName.trim()) {
        alert('Document duplicated as "' + newName + '"');
        closeDuplicateModal();
    } else {
        alert('Please enter a name');
    }
}

function handleDownload(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('downloadModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function closeDownloadModal() {
    document.getElementById('downloadModal').style.display = 'none';
}

function confirmDownload() {
    const format = document.querySelector('input[name="format"]:checked').value;
    alert('Downloading "' + currentDocName + '" as ' + format);
    closeDownloadModal();
}

function handleShare(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('shareInput').value = '';
    document.getElementById('editPermission').checked = true;
    document.getElementById('shareModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function closeShareModal() {
    document.getElementById('shareModal').style.display = 'none';
}

function confirmShare() {
    const emails = document.getElementById('shareInput').value;
    const canEdit = document.getElementById('editPermission').checked;
    if (emails.trim()) {
        alert('Document "' + currentDocName + '" shared with: ' + emails + '\nEdit permission: ' + (canEdit ? 'Yes' : 'No'));
        closeShareModal();
    } else {
        alert('Please enter at least one email address');
    }
}

function handleDelete(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('deleteDocName').textContent = 'Document: ' + currentDocName;
    document.getElementById('deleteModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

function confirmDelete() {
    alert('Document "' + currentDocName + '" has been deleted');
    closeDeleteModal();
}

// Handle Star/Unstar functionality
function handleStar(btn) {
    // Ensure we're working with the star button
    let starBtn = btn;
    if (!btn.classList.contains('doc-star-btn')) {
        // If called from dropdown, find the star button
        const docCard = btn.closest('.doc');
        if (!docCard) return;
        starBtn = docCard.querySelector('.doc-star-btn');
        if (!starBtn) return;
    }
    
    const docCard = starBtn.closest('.doc');
    if (!docCard) return; // Safety check
    
    const isStarred = docCard.classList.contains('starred');
    const docName = docCard.querySelector('p').textContent;
    const currentTags = docCard.getAttribute('data-tags') || '';
    
    // Toggle state
    if (isStarred) {
        // Unstar the document
        docCard.classList.remove('starred');
        starBtn.classList.remove('starred');
        starBtn.title = 'Add to starred';
        // Remove "starred" from data-tags
        const newTags = currentTags.replace(' starred', '').replace('starred ', '').replace('starred', '').trim();
        docCard.setAttribute('data-tags', newTags);
        console.log('Removed "' + docName + '" from starred');
    } else {
        // Star the document
        docCard.classList.add('starred');
        starBtn.classList.add('starred');
        starBtn.title = 'Remove from starred';
        // Add "starred" to data-tags if not already there
        if (!currentTags.includes('starred')) {
            docCard.setAttribute('data-tags', currentTags + ' starred');
        }
        console.log('Added "' + docName + '" to starred');
    }
    
    // Close more actions dropdown if open
    const dropdown = btn.closest('.more-actions-dropdown');
    if (dropdown) {
        dropdown.classList.remove('active');
    }
}

// Wrapper function for dropdown button - just pass the button directly now
function handleStarFromDropdown(btn) {
    handleStar(btn);
}

// Helper function to attach event listeners to action buttons
function attachActionListeners(container) {
    const moreButtons = container.querySelectorAll('.more-btn');
    moreButtons.forEach(btn => {
        // Clone to remove old listeners
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        
        newBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleMoreActions(this);
        });
    });
    
    const starButtons = container.querySelectorAll('.doc-star-btn');
    starButtons.forEach(btn => {
        // Clone to remove old listeners
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        
        newBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            handleStar(this);
            return false;
        });
    });
}

// Filter functionality for sidebar navigation
function applyFilter(filterValue) {
    console.log('Applying filter:', filterValue);
    const documents = document.querySelectorAll('.doc');
    const heading = document.querySelector('.documents h2');
    
    // Update heading based on filter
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
    
    // Filter documents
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

// Add new mock document to the grid
function addMockDocument() {
    const docName = prompt('Enter document name:');
    if (!docName) return;
    
    const fileType = prompt('Enter file type (PDF, DOCX, XLSX):') || 'PDF';
    const fileSize = prompt('Enter file size (e.g., 1.2 MB):') || '1.0 MB';
    const tags = prompt('Enter tags (space-separated, e.g., projects recent):') || 'recent';
    
    const fileIcons = {
        'PDF': 'bi-filetype-pdf',
        'DOCX': 'bi-filetype-docx',
        'XLSX': 'bi-file-earmark-spreadsheet'
    };
    
    const iconClass = fileIcons[fileType.toUpperCase()] || 'bi-file-earmark';
    
    const docCard = document.createElement('div');
    docCard.className = 'doc';
    docCard.setAttribute('data-tags', tags);
    docCard.innerHTML = `
        <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
        <span class="file-icon"><i class="bi ${iconClass}"></i></span>
        <p>${docName}</p>
        <small>${fileType} • ${fileSize}</small>
        <div class="doc-overlay">
            <div class="doc-actions">
                <button class="action-btn" title="Edit"><i class="bi bi-pencil"></i></button>
                <button class="action-btn" title="Upload"><i class="bi bi-upload"></i></button>
                <button class="action-btn" title="Share"><i class="bi bi-share"></i></button>
                <button class="action-btn more-btn" title="More"><i class="bi bi-three-dots-vertical"></i></button>
                <div class="more-actions-dropdown">
                    <div class="more-actions-group">
                        <button class="more-action-item" onclick="handleRename(this)"><i class="bi bi-pencil-square"></i> Rename</button>
                        <button class="more-action-item" onclick="handleMoveFolder(this)"><i class="bi bi-folder-plus"></i> Move to folder</button>
                        <button class="more-action-item" onclick="handleStarFromDropdown(this)"><i class="bi bi-star"></i> Add to starred</button>
                    </div>
                    <div class="more-actions-group">
                        <button class="more-action-item" onclick="handleDuplicate(this)"><i class="bi bi-files"></i> Duplicate</button>
                        <button class="more-action-item" onclick="handleDownload(this)"><i class="bi bi-download"></i> Download</button>
                        <button class="more-action-item" onclick="handleShare(this)"><i class="bi bi-share"></i> Share</button>
                    </div>
                    <div class="more-actions-group">
                        <button class="more-action-item delete-item" onclick="handleDelete(this)"><i class="bi bi-trash"></i> Delete</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add the card to the grid
    document.querySelector('.doc-grid').appendChild(docCard);
    
    // Attach event listeners to the new card
    attachActionListeners(docCard);
    
    console.log('Added new document: ' + docName);
}

// Add click listener to more button and filter buttons
document.addEventListener('DOMContentLoaded', function() {
    // Sync visual starred state with data-tags on page load
    document.querySelectorAll('.doc').forEach(doc => {
        const tags = doc.getAttribute('data-tags') || '';
        const starBtn = doc.querySelector('.doc-star-btn');
        
        if (tags.includes('starred') && starBtn) {
            doc.classList.add('starred');
            starBtn.classList.add('starred');
            starBtn.title = 'Remove from starred';
        }
    });
    
    // Handle sidebar filter buttons
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const filterValue = this.getAttribute('data-filter');
            
            // Update active button
            document.querySelectorAll('.nav-btn').forEach(b => {
                b.classList.remove('active');
            });
            this.classList.add('active');
            
            // Apply filter
            applyFilter(filterValue);
            
            e.preventDefault();
        });
    });
    
    // Attach action listeners to all documents on initial load
    const docGrid = document.querySelector('.doc-grid');
    if (docGrid) {
        attachActionListeners(docGrid);
    }
});

// Make all functions globally accessible for onclick handlers
window.toggleViewMode = toggleViewMode;
window.toggleMoreActions = toggleMoreActions;
window.applyFilter = applyFilter;
window.handleRename = handleRename;
window.closeRenameModal = closeRenameModal;
window.confirmRename = confirmRename;
window.handleMoveFolder = handleMoveFolder;
window.closeMoveFolderModal = closeMoveFolderModal;
window.confirmMoveFolder = confirmMoveFolder;
window.handleUnstar = handleUnstar;
window.handleDuplicate = handleDuplicate;
window.closeDuplicateModal = closeDuplicateModal;
window.confirmDuplicate = confirmDuplicate;
window.handleDownload = handleDownload;
window.closeDownloadModal = closeDownloadModal;
window.confirmDownload = confirmDownload;
window.handleShare = handleShare;
window.closeShareModal = closeShareModal;
window.confirmShare = confirmShare;
window.handleDelete = handleDelete;
window.closeDeleteModal = closeDeleteModal;
window.confirmDelete = confirmDelete;
window.handleStar = handleStar;
window.handleStarFromDropdown = handleStarFromDropdown;
window.addMockDocument = addMockDocument;
window.openCreateFolderModal = openCreateFolderModal;
window.closeCreateFolderModal = closeCreateFolderModal;
window.confirmCreateFolder = confirmCreateFolder;
