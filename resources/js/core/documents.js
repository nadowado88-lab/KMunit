// Document Management Functions

let currentDocName = '';

// Handle Star/Unstar functionality
function handleStar(btn) {
    let starBtn = btn;
    if (!btn.classList.contains('doc-star-btn')) {
        const docCard = btn.closest('.doc');
        if (!docCard) return;
        starBtn = docCard.querySelector('.doc-star-btn');
        if (!starBtn) return;
    }
    
    const docCard = starBtn.closest('.doc');
    if (!docCard) return;
    
    const isStarred = docCard.classList.contains('starred');
    const docName = docCard.querySelector('p').textContent;
    const currentTags = docCard.getAttribute('data-tags') || '';
    
    if (isStarred) {
        docCard.classList.remove('starred');
        starBtn.classList.remove('starred');
        starBtn.title = 'Add to starred';
        const newTags = currentTags.replace(' starred', '').replace('starred ', '').replace('starred', '').trim();
        docCard.setAttribute('data-tags', newTags);
        console.log('Removed "' + docName + '" from starred');
    } else {
        docCard.classList.add('starred');
        starBtn.classList.add('starred');
        starBtn.title = 'Remove from starred';
        if (!currentTags.includes('starred')) {
            docCard.setAttribute('data-tags', currentTags + ' starred');
        }
        console.log('Added "' + docName + '" to starred');
    }
    
    const dropdown = btn.closest('.more-actions-dropdown');
    if (dropdown) {
        dropdown.classList.remove('show');
    }
}

function handleStarFromDropdown(btn) {
    handleStar(btn);
}

// Rename document
function handleRename(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('renameInput').value = currentDocName;
    document.getElementById('renameModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('show');
}

function closeRenameModal() {
    document.getElementById('renameModal').style.display = 'none';
}

function confirmRename() {
    const newName = document.getElementById('renameInput').value;
    const currentName = document.getElementById('renameInput').dataset.originalName || currentDocName;
    
    if (!newName.trim()) {
        alert('Please enter a name');
        return;
    }
    
    if (newName === currentName) {
        closeRenameModal();
        return;
    }
    
    // If we have a document ID (from editDocument), use API
    if (window.currentEditDocId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        
        fetch(`/documents/${window.currentEditDocId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ name: newName })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadDocuments();
                closeRenameModal();
            } else {
                alert('Error renaming document');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error renaming document');
        });
        
        window.currentEditDocId = null;
    } else {
        // Fallback for old functionality
        alert('Document renamed from "' + currentName + '" to "' + newName + '"');
        closeRenameModal();
    }
}

// Move to folder
function handleMoveFolder(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('folderSelect').value = '';
    document.getElementById('moveFolderModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('show');
}

function closeMoveFolderModal() {
    document.getElementById('moveFolderModal').style.display = 'none';
}

function confirmMoveFolder() {
    const folder = document.getElementById('folderSelect').value;
    if (!folder) {
        alert('Please select a folder');
        return;
    }
    
    // Find the document card
    const docCards = document.querySelectorAll('.doc');
    let docCard = null;
    for (let card of docCards) {
        if (card.querySelector('p').textContent === currentDocName) {
            docCard = card;
            break;
        }
    }
    
    if (docCard) {
        // Update the document's tags to reflect the folder move
        const currentTags = docCard.getAttribute('data-tags') || '';
        const newTags = currentTags + ' ' + folder.toLowerCase();
        docCard.setAttribute('data-tags', newTags);
        console.log('Document "' + currentDocName + '" moved to "' + folder + '"');
    }
    
    alert('Document "' + currentDocName + '" moved to "' + folder + '"');
    closeMoveFolderModal();
}

// Duplicate document
function handleDuplicate(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('duplicateInput').value = currentDocName + ' (Copy)';
    document.getElementById('duplicateModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('show');
}

function closeDuplicateModal() {
    document.getElementById('duplicateModal').style.display = 'none';
}

function confirmDuplicate() {
    const newName = document.getElementById('duplicateInput').value;
    console.log('confirmDuplicate called - Original:', currentDocName, 'New:', newName);
    
    if (!newName.trim()) {
        alert('Please enter a name');
        return;
    }
    
    // Find the original document card
    const docCards = document.querySelectorAll('.doc');
    console.log('Total doc cards found:', docCards.length);
    
    let originalDoc = null;
    for (let card of docCards) {
        const cardName = card.querySelector('p').textContent;
        console.log('Checking card for duplication:', cardName);
        if (cardName === currentDocName) {
            originalDoc = card;
            console.log('Found original document to duplicate');
            break;
        }
    }
    
    if (originalDoc) {
        // Clone the document card
        const clonedDoc = originalDoc.cloneNode(true);
        clonedDoc.querySelector('p').textContent = newName;
        clonedDoc.querySelector('p').title = newName;
        const docGrid = document.querySelector('.doc-grid');
        if (docGrid) {
            docGrid.appendChild(clonedDoc);
            console.log('Cloned document appended to grid');
            attachActionListeners(docGrid);
            initStarredDocuments();
        } else {
            console.error('doc-grid not found');
        }
    } else {
        console.error('Original document not found for:', currentDocName);
    }
    
    alert('Document duplicated as "' + newName + '"');
    closeDuplicateModal();
}

// Download document
function handleDownload(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('downloadModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('show');
}

function closeDownloadModal() {
    document.getElementById('downloadModal').style.display = 'none';
}

function confirmDownload() {
    const formatInput = document.querySelector('input[name="format"]:checked');
    if (!formatInput) {
        alert('Please select a format');
        return;
    }
    
    const format = formatInput.value;
    console.log('Downloading "' + currentDocName + '" as ' + format);
    alert('Downloading "' + currentDocName + '" as ' + format);
    closeDownloadModal();
}

// Share document
function handleShare(btn) {
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    document.getElementById('shareInput').value = '';
    document.getElementById('editPermission').checked = true;
    document.getElementById('shareModal').style.display = 'flex';
    btn.closest('.more-actions-dropdown').classList.remove('show');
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

// Delete document
function handleDelete(btn) {
    console.log('handleDelete called');
    currentDocName = btn.closest('.doc').querySelector('p').textContent;
    console.log('Document name:', currentDocName);
    
    const deleteModal = document.getElementById('deleteModal');
    const deleteDocName = document.getElementById('deleteDocName');
    
    console.log('deleteModal element:', deleteModal);
    console.log('deleteDocName element:', deleteDocName);
    
    if (deleteDocName) {
        deleteDocName.textContent = 'Document: ' + currentDocName;
    }
    
    if (deleteModal) {
        deleteModal.style.display = 'flex';
        console.log('deleteModal display set to flex');
        console.log('deleteModal computed style display:', window.getComputedStyle(deleteModal).display);
    } else {
        console.error('deleteModal not found!');
    }
    
    const dropdown = btn.closest('.more-actions-dropdown');
    if (dropdown) {
        dropdown.classList.remove('show');
    }
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

function confirmDelete() {
    console.log('confirmDelete called for:', currentDocName);
    
    // Find and remove the document card
    const docCards = document.querySelectorAll('.doc');
    console.log('Total doc cards found:', docCards.length);
    
    let docCard = null;
    for (let card of docCards) {
        const cardName = card.querySelector('p').textContent;
        console.log('Checking card:', cardName);
        if (cardName === currentDocName) {
            docCard = card;
            console.log('Found matching card:', docCard);
            break;
        }
    }
    
    if (docCard) {
        docCard.remove();
        console.log('Document "' + currentDocName + '" has been deleted');
    } else {
        console.error('Document card not found for:', currentDocName);
    }
    
    alert('Document "' + currentDocName + '" has been deleted');
    closeDeleteModal();
}

// Add mock document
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
    
    document.querySelector('.doc-grid').appendChild(docCard);
    attachActionListeners(docCard);
    console.log('Added new document: ' + docName);
}

// Export functions
window.handleStar = handleStar;
window.handleStarFromDropdown = handleStarFromDropdown;
window.handleRename = handleRename;
window.closeRenameModal = closeRenameModal;
window.confirmRename = confirmRename;
window.handleMoveFolder = handleMoveFolder;
window.closeMoveFolderModal = closeMoveFolderModal;
window.confirmMoveFolder = confirmMoveFolder;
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
window.addMockDocument = addMockDocument;
