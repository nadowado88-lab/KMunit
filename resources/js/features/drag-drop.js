// Drag and Drop Functionality for Upload

function setupDragDrop() {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('file-input');
    const uploadModal = document.getElementById('uploadModal');

    if (!dropZone) {
        console.warn('dropZone element not found - drag and drop will not work');
        return;
    }

    console.log('Setting up drag and drop for upload');

    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    // Highlight drop zone when dragging over
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.add('drag-over');
        });
    });

    // Remove highlight when not dragging
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.remove('drag-over');
        });
    });

    // Handle dropped files
    dropZone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            uploadFiles(files);
        }
    });

    // Handle file input change
    if (fileInput) {
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                uploadFiles(e.target.files);
            }
        });
    }
}

function uploadFiles(files) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        alert('Security error: CSRF token not found. Please refresh the page.');
        return;
    }
    
    console.log(`Starting upload of ${files.length} files`);
    
    // Show progress container
    let progressContainer = document.getElementById('uploadProgress');
    if (!progressContainer) {
        const container = document.createElement('div');
        container.id = 'uploadProgress';
        container.style.cssText = 'margin-top: 20px; display: flex; flex-direction: column; gap: 10px;';
        const dropZone = document.getElementById('dropZone');
        if (dropZone && dropZone.parentElement) {
            dropZone.parentElement.insertBefore(container, dropZone.nextElementSibling);
        }
        progressContainer = container;
    }
    progressContainer.style.display = 'flex';

    Array.from(files).forEach((file, index) => {
        // Validate file type
        const validTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'image/png',
            'image/jpeg'
        ];
        
        const fileType = file.type || 'unknown';
        console.log(`File ${index + 1}: ${file.name} (${fileType})`);
        
        if (!validTypes.includes(fileType)) {
            console.warn(`File type not supported: ${file.name} (${fileType})`);
            return;
        }

        const formData = new FormData();
        formData.append('file', file);
        formData.append('_token', csrfToken);

        // Create progress element
        const progressDiv = document.createElement('div');
        progressDiv.className = 'upload-progress';
        progressDiv.innerHTML = `
            <div class="progress-item">
                <div class="progress-info">
                    <span class="file-name">${file.name}</span>
                    <span class="progress-percentage">0%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 0%"></div>
                </div>
                <div class="progress-status" style="font-size: 12px; color: #999; margin-top: 4px;">Uploading...</div>
            </div>
        `;
        
        const currentProgressContainer = document.getElementById('uploadProgress');
        if (currentProgressContainer) {
            currentProgressContainer.appendChild(progressDiv);
        }

        // Upload file
        console.log(`Uploading file: ${file.name}`);
        fetch('/documents/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log(`Upload response status: ${response.status}`);
            return response.json().then(data => ({ status: response.status, data }));
        })
        .then(({ status, data }) => {
            const statusDiv = progressDiv.querySelector('.progress-status');
            if (status === 201 && data.success) {
                console.log(`Upload successful: ${file.name}`);
                progressDiv.querySelector('.progress-percentage').textContent = '100%';
                progressDiv.querySelector('.progress-fill').style.width = '100%';
                if (statusDiv) statusDiv.textContent = 'Complete!';
                
                // Update documents list after all uploads complete
                setTimeout(() => {
                    console.log('Reloading documents...');
                    loadDocuments();
                    // Close modal after successful upload
                    const modal = document.getElementById('uploadModal');
                    if (modal) modal.style.display = 'none';
                    // Clear progress after delay
                    setTimeout(() => {
                        const container = document.getElementById('uploadProgress');
                        if (container) container.innerHTML = '';
                    }, 500);
                }, 500);
            } else {
                console.error('Upload failed:', data);
                if (statusDiv) statusDiv.textContent = `Error: ${data.message || 'Unknown error'}`;
                if (statusDiv) statusDiv.style.color = '#d32f2f';
            }
        })
        .catch(error => {
            console.error('Network error:', error);
            const statusDiv = progressDiv.querySelector('.progress-status');
            if (statusDiv) {
                statusDiv.textContent = `Error: Network error`;
                statusDiv.style.color = '#d32f2f';
            }
        });
    });
}

function loadDocuments() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    console.log('Loading documents from /documents/');
    fetch('/documents/', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken || ''
        }
    })
    .then(response => {
        console.log(`Documents fetch status: ${response.status}`);
        return response.json();
    })
    .then(documents => {
        console.log(`Loaded ${documents.length} documents`);
        displayDocuments(documents);
    })
    .catch(error => {
        console.error('Error loading documents:', error);
        alert('Failed to load documents: ' + error.message);
    });
}

function displayDocuments(documents) {
    const documentsGrid = document.querySelector('.doc-grid');
    if (!documentsGrid) return;

    documentsGrid.innerHTML = '';

    if (documents.length === 0) {
        documentsGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 40px;">No documents uploaded yet</p>';
        return;
    }

    documents.forEach(doc => {
        // Determine file type icon and class
        let fileIconClass = 'file-generic-icon';
        let fileIcon = '<i class="bi bi-file-earmark"></i>';
        let fileType = 'FILE';
        
        if (doc.original_name.endsWith('.pdf')) {
            fileIconClass = 'file-pdf-icon';
            fileIcon = '<i class="bi bi-filetype-pdf"></i>';
            fileType = 'PDF';
        } else if (doc.original_name.endsWith('.docx') || doc.original_name.endsWith('.doc')) {
            fileIconClass = 'file-docx-icon';
            fileIcon = '<i class="bi bi-filetype-docx"></i>';
            fileType = 'DOCX';
        } else if (doc.original_name.endsWith('.xlsx') || doc.original_name.endsWith('.xls')) {
            fileIconClass = 'file-xlsx-icon';
            fileIcon = '<i class="bi bi-filetype-xlsx"></i>';
            fileType = 'XLSX';
        } else if (doc.original_name.match(/\.(png|jpg|jpeg)$/i)) {
            fileIconClass = 'file-image-icon';
            fileIcon = '<i class="bi bi-image"></i>';
            fileType = 'IMAGE';
        }

        // Format file size
        const fileSizeKB = (doc.file_size / 1024).toFixed(1);
        
        const docCard = document.createElement('div');
        docCard.className = 'doc';
        docCard.setAttribute('data-tags', 'recent');
        docCard.setAttribute('data-doc-id', doc.id);
        docCard.innerHTML = `
            <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
            <span class="${fileIconClass}">${fileIcon}</span>
            <p title="${doc.original_name}">${doc.original_name}</p>
            <small>${fileType} • ${fileSizeKB} KB</small>
            <div class="doc-overlay">
                <div class="doc-actions">
                    <button class="action-btn" title="Edit" onclick="editDocument(${doc.id})"><i class="bi bi-pencil"></i></button>
                    <button class="action-btn" title="Upload" onclick="handleUpload(${doc.id})"><i class="bi bi-upload"></i></button>
                    <button class="action-btn" title="Share" onclick="handleShareIcon(${doc.id})"><i class="bi bi-share"></i></button>
                    <button class="action-btn more-btn" title="More"><i class="bi bi-three-dots-vertical"></i></button>
                    <div class="more-actions-dropdown">
                        <div class="more-actions-group">
                            <button class="more-action-item" onclick="renameDocument(${doc.id})"><i class="bi bi-pencil-square"></i> Rename</button>
                            <button class="more-action-item" onclick="handleMoveFolder(this)"><i class="bi bi-folder-plus"></i> Move to folder</button>
                            <button class="more-action-item" onclick="handleStarFromDropdown(this)"><i class="bi bi-star"></i> Add to starred</button>
                        </div>
                        <div class="more-actions-group">
                            <button class="more-action-item" onclick="handleDuplicate(this)"><i class="bi bi-files"></i> Duplicate</button>
                            <button class="more-action-item" onclick="handleDownload(this)"><i class="bi bi-download"></i> Download</button>
                            <button class="more-action-item" onclick="handleShare(this)"><i class="bi bi-share"></i> Share</button>
                        </div>
                        <div class="more-actions-group">
                            <button class="more-action-item delete-item" onclick="deleteDocument(${doc.id})"><i class="bi bi-trash"></i> Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        documentsGrid.appendChild(docCard);
        
        // Add click handler to toggle More menu visibility
        const moreBtn = docCard.querySelector('.more-btn');
        const moreDropdown = docCard.querySelector('.more-actions-dropdown');
        
        if (moreBtn && moreDropdown) {
            moreBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                // Close all other dropdowns
                document.querySelectorAll('.more-actions-dropdown').forEach(dropdown => {
                    if (dropdown !== moreDropdown) dropdown.classList.remove('show');
                });
                // Toggle current dropdown
                moreDropdown.classList.toggle('show');
            });
        }
        
        // Close dropdown when clicking dropdown items
        if (moreDropdown) {
            moreDropdown.addEventListener('click', (e) => {
                if (e.target.closest('.more-action-item')) {
                    moreDropdown.classList.remove('show');
                }
            });
        }
        
        // Handle overlay visibility on hover
        const docOverlay = docCard.querySelector('.doc-overlay');
        let hideTimeout;
        
        docCard.addEventListener('mouseenter', () => {
            clearTimeout(hideTimeout);
            docOverlay.classList.add('visible');
        });
        docCard.addEventListener('mouseleave', () => {
            hideTimeout = setTimeout(() => {
                if (!docOverlay.matches(':hover')) {
                    docOverlay.classList.remove('visible');
                }
            }, 100);
        });
        docOverlay.addEventListener('mouseenter', () => {
            clearTimeout(hideTimeout);
            docOverlay.classList.add('visible');
        });
        docOverlay.addEventListener('mouseleave', () => {
            hideTimeout = setTimeout(() => {
                docOverlay.classList.remove('visible');
            }, 100);
        });
    });
}

// Close menus when clicking outside
document.addEventListener('click', () => {
    document.querySelectorAll('.more-actions-dropdown').forEach(menu => {
        menu.classList.remove('show');
    });
});

function deleteDocument(id) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    if (!confirm('Move to trash?')) return;

    fetch(`/documents/${id}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadDocuments();
        }
    })
    .catch(error => console.error('Error:', error));
}

function editDocument(id) {
    const docCard = document.querySelector(`[data-doc-id="${id}"]`);
    const fileName = docCard?.querySelector('p')?.textContent || '';
    
    // Store the ID for use in confirmRename
    window.currentEditDocId = id;
    
    // Open rename modal
    document.getElementById('renameInput').value = fileName;
    document.getElementById('renameModal').style.display = 'flex';
}

function renameDocument(id) {
    editDocument(id);
}

function permanentlyDeleteDocument(id) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    if (!confirm('Permanently delete? This cannot be undone.')) return;

    fetch(`/documents/${id}/permanent`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadDocuments();
        }
    })
    .catch(error => console.error('Error:', error));
}

function downloadDocument(id) {
    window.location.href = `/documents/${id}/download`;
}

function handleRename(element) {
    const docCard = element.closest('.doc');
    const docId = docCard?.getAttribute('data-doc-id');
    if (docId) editDocument(parseInt(docId));
}

function handleMoveFolder(element) {
    alert('Move to folder functionality coming soon');
}

function handleStarFromDropdown(element) {
    alert('Star functionality coming soon');
}

function handleDuplicate(element) {
    alert('Duplicate functionality coming soon');
}

function handleDownload(element) {
    const docCard = element.closest('.doc');
    const docId = docCard?.getAttribute('data-doc-id');
    if (docId) downloadDocument(parseInt(docId));
}

function handleShare(element) {
    alert('Share functionality coming soon');
}

function handleUpload(id) {
    alert('Upload replacement functionality coming soon');
}

function handleShareIcon(id) {
    alert('Share functionality coming soon');
}

// Export functions
window.setupDragDrop = setupDragDrop;
window.uploadFiles = uploadFiles;
window.loadDocuments = loadDocuments;
window.displayDocuments = displayDocuments;
window.deleteDocument = deleteDocument;
window.editDocument = editDocument;
window.renameDocument = renameDocument;
window.permanentlyDeleteDocument = permanentlyDeleteDocument;
window.downloadDocument = downloadDocument;
window.handleRename = handleRename;
window.handleMoveFolder = handleMoveFolder;
window.handleStarFromDropdown = handleStarFromDropdown;
window.handleDuplicate = handleDuplicate;
window.handleDownload = handleDownload;
window.handleShare = handleShare;
window.handleUpload = handleUpload;
window.handleShareIcon = handleShareIcon;

