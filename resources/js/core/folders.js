// Folder Management Functions

let currentFolderName = '';

// Open create folder modal
function openCreateFolderModal() {
    document.getElementById('createFolderModal').style.display = 'flex';
    document.getElementById('folderNameInput').value = '';
    document.getElementById('folderNameInput').focus();
}

// Close create folder modal
function closeCreateFolderModal() {
    document.getElementById('createFolderModal').style.display = 'none';
}

// Create folder
function confirmCreateFolder() {
    const folderName = document.getElementById('folderNameInput').value.trim();
    
    if (!folderName) {
        alert('Please enter a folder name');
        return;
    }
    
    if (folderName.length > 50) {
        alert('Folder name must be less than 50 characters');
        return;
    }
    
    if (/[<>:"|?*]/.test(folderName)) {
        alert('Folder name contains invalid characters');
        return;
    }
    
    addFolderToSidebar(folderName);
    alert('Folder "' + folderName + '" created successfully!');
    closeCreateFolderModal();
}

// Add folder to sidebar navigation
function addFolderToSidebar(folderName) {
    const sidebarNav = document.querySelector('.sidebar-nav');
    const folderButton = document.createElement('button');
    
    folderButton.className = 'nav-btn';
    folderButton.setAttribute('data-filter', folderName.toLowerCase().replace(/\s+/g, '-'));
    folderButton.textContent = folderName;
    
    const newFolderBtn = Array.from(sidebarNav.querySelectorAll('.nav-btn')).find(btn => btn.textContent.includes('+ New Folder'));
    if (newFolderBtn) {
        newFolderBtn.parentNode.insertBefore(folderButton, newFolderBtn);
    } else {
        sidebarNav.appendChild(folderButton);
    }
    
    folderButton.addEventListener('click', function(e) {
        filterDocumentsByFolder(folderName);
    });
}

// Filter documents by folder
function filterDocumentsByFolder(folderName) {
    const filterValue = folderName.toLowerCase().replace(/\s+/g, '-');
    const documents = document.querySelectorAll('.doc');
    
    documents.forEach(doc => {
        const tags = doc.getAttribute('data-tags');
        if (tags && tags.includes(filterValue)) {
            doc.classList.remove('hidden');
        } else {
            doc.classList.add('hidden');
        }
    });
    
    document.querySelectorAll('.sidebar .nav-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    const folderBtn = Array.from(document.querySelectorAll('.sidebar .nav-btn')).find(btn => 
        btn.textContent.trim() === folderName
    );
    if (folderBtn) {
        folderBtn.classList.add('active');
    }
    
    document.querySelector('.documents h2').textContent = folderName;
}

// Handle "+ New Folder" button click
function initFolderNewButton() {
    const newFolderBtn = Array.from(document.querySelectorAll('.nav-btn')).find(btn => 
        btn.textContent.includes('+ New Folder')
    );
    
    if (newFolderBtn) {
        newFolderBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            openCreateFolderModal();
        });
    }
}

// Close modal when clicking outside
function setupFolderModalBackdrop() {
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('createFolderModal');
        if (modal && event.target === modal) {
            closeCreateFolderModal();
        }
    });
}

// Allow Enter key to create folder
function setupFolderKeypress() {
    document.addEventListener('keypress', function(event) {
        if (event.key === 'Enter' && document.getElementById('createFolderModal').style.display === 'flex') {
            confirmCreateFolder();
        }
    });
}

// Setup close button and cancel buttons
function setupFolderModalButtons() {
    const closeBtn = document.querySelector('#createFolderModal .modal-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeCreateFolderModal();
        });
    }
    
    const cancelBtns = document.querySelectorAll('#createFolderModal .btn-cancel');
    cancelBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeCreateFolderModal();
        });
    });
}

// Export functions
window.openCreateFolderModal = openCreateFolderModal;
window.closeCreateFolderModal = closeCreateFolderModal;
window.confirmCreateFolder = confirmCreateFolder;
window.initFolderNewButton = initFolderNewButton;
window.setupFolderModalBackdrop = setupFolderModalBackdrop;
window.setupFolderKeypress = setupFolderKeypress;
window.setupFolderModalButtons = setupFolderModalButtons;
