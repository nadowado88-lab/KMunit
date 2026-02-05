<!DOCTYPE html>
<html lang="en">
<head>
    <!-- METADATA & ASSETS -->
    <!-- Document title and meta information -->
    <meta charset="UTF-8">
    <title>DocVault - Document Manager</title>
    <!-- Vite build tool - bundles CSS and JavaScript files -->
    @vite(['resources/js/app.css', 'resources/js/app.js', 'resources/js/docvault-interactions.js', 'resources/js/folder-management.js'])
    <!-- Bootstrap Icons CDN - provides icon library -->
    <link rel="icon" type="image/png" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body>

<!-- MAIN CONTAINER - Page wrapper -->
<div class="container">

    <!-- SIDEBAR NAVIGATION - Left sidebar with navigation buttons -->
    <div class="sidebar">
        <h2>DocVault</h2>
        <p class="subtitle">Document Manager</p>
        <button class="upload-btn" onclick="addMockDocument()">Upload Document</button>

        <!-- SIDEBAR NAVIGATION BUTTONS - Filter and folder navigation -->
        <div class="sidebar-nav">
                <button class="nav-btn active" data-filter="all">All Documents</button>
                <button class="nav-btn" data-filter="recent">Recent</button>
                <button class="nav-btn" data-filter="starred">Starred</button>
                <button class="nav-btn" data-filter="trash">Trash</button>

                <!-- FOLDER SECTION LABEL AND BUTTONS - Pre-existing and user-created folders -->
                <div class="folder-label">Folders</div>
                <button class="nav-btn" data-filter="projects">Projects</button>
                <button class="nav-btn" data-filter="contracts">Contracts</button>
                <button class="nav-btn" data-filter="invoices">Invoices</button>
                <button class="nav-btn" data-filter="reports">Reports</button>
                <button class="nav-btn" data-filter="all" onclick="openCreateFolderModal()">+ New Folder</button>
        </div>

        <!-- SIDEBAR BOTTOM SECTION - Settings button -->
        <div class="sidebar-bottom">
            <button class="settings-btn"><i class="bi bi-gear"></i> Settings</button>
        </div>
    </div>

    <!-- MAIN CONTENT AREA - Right side with documents and stats -->
    <div class="main">

        <!-- TOP BAR - Search and filter controls -->
        <div class="top-bar">
            <div class="top-bar-left">
                <input type="text" placeholder="Search Document">
                <select class="filter">
                    <option>All Files</option>
                    <option>PDF</option>
                    <option>DOCX</option>
                    <option>XLSX</option>
                </select>
            </div>
            <div class="top-bar-right">
                <!-- NOTIFICATION BUTTON - Bell icon with orange color -->
                <button class="round-btn notification-btn"><i class="bi bi-bell-fill" style="color: orange;"></i></button>
                <!-- USER PROFILE BUTTON - Person icon with blue color -->
                <button class="round-btn login-btn"><i class="bi bi-person-fill" style="color: blue;"></i></button>
            </div>
        </div>

        <!-- STATISTICS CARDS - Shows document stats (total, storage, uploads, trash) -->
        <div class="top-cards">
            <div class="stats-card">
                <div class="TotalDocuments" data-tags="Total Documents">
                    <!-- TOTAL DOCUMENTS STAT CARD -->
                    <div class="stats-card-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="stats-card-icon-green"><p>+12%</p></div>
                    <p>8</p>
                    <small>Total Documents</small>
                </div>
            </div>

            <div class="stats-card">
                <div class="StorageUsed" data-tags="Storage Used">
                    <!-- STORAGE USED STAT CARD -->
                    <div class="stats-card-icon">
                        <i class="bi bi-hdd"></i>
                    </div>
                    <div class="stats-card-icon-grey"><p>of 50 GB</p></div>
                    <p>24.5 GB</p>
                    <small>Storage Used</small>
                </div>
            </div>

            <div class="stats-card">
                <div class="RecentUploads" data-tags="Recent Uploads">
                    <!-- RECENT UPLOADS STAT CARD -->
                    <div class="stats-card-icon">
                        <i class="bi bi-upload"></i>
                    </div>
                    <div class="stats-card-icon-green"><p>+ 3 this week</p></div>
                    <p>14</p>
                    <small>Recent Uploads</small>
                </div>
            </div>

            <div class="stats-card">
                <div class="TrashItems" data-tags="Trash Items">
                    <!-- TRASH ITEMS STAT CARD -->
                    <div class="stats-card-icon">
                        <i class="bi bi-trash"></i>
                    </div>
                    <div class="stats-card-icon-red"><p>2 expiring soon</p></div>
                    <p>5</p>
                    <small>Trash Items</small>
                </div>
            </div>
        </div>

        <!-- DOCUMENT GRID - Main content area with all documents -->
        <div class="documents">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>All Documents</h2>
                <div class="view-toggle" style="display: flex; gap: 8px;">
                    <button class="view-toggle-btn active" data-view="grid" onclick="toggleViewMode('grid')" title="Grid view">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </button>
                    <button class="view-toggle-btn" data-view="list" onclick="toggleViewMode('list')" title="List view">
                        <i class="bi bi-list-ul"></i>
                    </button>
                </div>
            </div>

            <!-- DOCUMENT CARDS GRID - Individual document items with actions -->
            <div class="doc-grid">
                <!-- DOCUMENT ITEM - Q4 Financial Report (PDF) -->
                <div class="doc" data-tags="reports recent">
                    <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
                    <span class="file-pdf-icon"><i class="bi bi-filetype-pdf"></i></span>
                    <p>Q4 Financial Report</p>
                    <small>PDF • 2.4 MB</small>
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
                </div>

                <div class="doc" data-tags="projects">
                    <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
                    <span class="file-docx-icon"><i class="bi bi-filetype-docx"></i></span>
                    <p>Project Proposal</p>
                    <small>DOCX • 1.2 MB</small>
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
                </div>

                <div class="doc" data-tags="invoices">
                    <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
                    <span class="file-excel-icon"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                    <p>Budget Analysis</p>
                    <small>XLSX • 856 KB</small>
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
                </div>

                <div class="doc" data-tags="contracts">
                    <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
                    <span class="file-pdf-icon"><i class="bi bi-filetype-pdf"></i></span>
                    <p>Contract Agreement</p>
                    <small>PDF • 3.2 MB</small>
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
                </div>

                <div class="doc" data-tags="recent">
                    <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
                    <span class="file-docx-icon"><i class="bi bi-filetype-docx"></i></span>
                    <p>Meeting Notes</p>
                    <small>DOCX • 245 KB</small>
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
                </div>

                <div class="doc" data-tags="reports">
                    <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
                    <span class="file-excel-icon"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                    <p>Sales Data 2024</p>
                    <small>XLSX • 1.6 MB</small>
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
                </div>

            </div>

        </div>
    </div>
</div>

<!-- ===== MODAL DIALOGS - Below are all the modal windows for various actions ===== -->

<!-- RENAME MODAL - Modal for renaming documents -->
<div id="renameModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Rename Document</h3>
                <small>Enter a new name for your document</small>
            </div>
            <button class="modal-close" onclick="closeRenameModal()">✕</button>
        </div>
        <div class="modal-body">
            <input type="text" id="renameInput" placeholder="Enter new name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeRenameModal()">Cancel</button>
            <button type="button" class="btn-primary" onclick="confirmRename()">Rename</button>
        </div>
    </div>
</div>

<!-- MOVE TO FOLDER MODAL - Modal for moving documents to different folders -->
<div id="moveFolderModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Move to Folder</h3>
                <small>Select a destination folder</small>
            </div>
            <button class="modal-close" onclick="closeMoveFolderModal()">✕</button>
        </div>
        <div class="modal-body">
            <select id="folderSelect" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Select a folder</option>
                <option value="projects">Projects</option>
                <option value="contracts">Contracts</option>
                <option value="invoices">Invoices</option>
                <option value="reports">Reports</option>
            </select>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeMoveFolderModal()">Cancel</button>
            <button type="button" class="btn-primary" onclick="confirmMoveFolder()">Move</button>
        </div>
    </div>
</div>

<!-- DUPLICATE MODAL - Modal for creating copies of documents -->
<div id="duplicateModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Duplicate Document</h3>
                <small>Create a copy of this document</small>
            </div>
            <button class="modal-close" onclick="closeDuplicateModal()">✕</button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 15px;">Enter a name for the duplicated document:</p>
            <input type="text" id="duplicateInput" placeholder="Enter new name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeDuplicateModal()">Cancel</button>
            <button type="button" class="btn-primary" onclick="confirmDuplicate()">Duplicate</button>
        </div>
    </div>
</div>

<!-- DOWNLOAD MODAL - Modal for downloading documents with format options -->
<div id="downloadModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Download Document</h3>
                <small>Select download options</small>
            </div>
            <button class="modal-close" onclick="closeDownloadModal()">✕</button>
        </div>
        <div class="modal-body">
            <div style="margin-bottom: 15px;">
                <label style="display: flex; align-items: center; margin-bottom: 10px;">
                    <input type="radio" name="format" value="original" checked> Download in original format
                </label>
                <label style="display: flex; align-items: center;">
                    <input type="radio" name="format" value="pdf"> Convert and download as PDF
                </label>
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeDownloadModal()">Cancel</button>
            <button type="button" class="btn-primary" onclick="confirmDownload()">Download</button>
        </div>
    </div>
</div>

<!-- SHARE MODAL - Modal for sharing documents with other users via email -->
<div id="shareModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Share Document</h3>
                <small>Share with others</small>
            </div>
            <button class="modal-close" onclick="closeShareModal()">✕</button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 10px;">Enter email addresses to share with (comma-separated):</p>
            <input type="text" id="shareInput" placeholder="email@example.com, another@example.com" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 15px;">
            <label style="display: flex; align-items: center;">
                <input type="checkbox" id="editPermission" checked> Allow editing
            </label>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeShareModal()">Cancel</button>
            <button type="button" class="btn-primary" onclick="confirmShare()">Share</button>
        </div>
    </div>
</div>

<!-- DELETE MODAL - Modal for confirming document deletion (permanent action) -->
<div id="deleteModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Delete Document</h3>
                <small>This action cannot be undone</small>
            </div>
            <button class="modal-close" onclick="closeDeleteModal()">✕</button>
        </div>
        <div class="modal-body">
            <p style="color: #d32f2f; margin-bottom: 15px;">Are you sure you want to delete this document? This action cannot be undone.</p>
            <p id="deleteDocName" style="font-weight: bold;"></p>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" class="btn-delete" onclick="confirmDelete()" style="background-color: #d32f2f; color: white; border: none;">Delete</button>
        </div>
    </div>
</div>

<!-- UPLOAD MODAL - Modal for uploading new documents with drag-and-drop support -->
<div id="uploadModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Upload Document</h3>
                <small>Drag and drop files here</small>
            </div>
            <button class="modal-close" id="closeModal">✕</button>
        </div>
        <div class="modal-body">
            <div class="drop-zone" id="dropZone">
                <div class="drop-icon">📁</div>
                <h4>Drop your files here</h4>
                <small>or click the button below to browse</small>
                <p>or</p>
                <button type="button" class="btn-browse" id="browseBtn">Browse Files</button>
                <input type="file" id="file-input" multiple accept=".pdf,.docx,.xlsx,.png,.jpg,.jpeg" style="display: none;" />
            </div>

            <div class="file-types">
                <p class="file-types-label">Supported formats:</p>
                <div class="file-type-list">
                    <span class="file-type-badge pdf-badge">📄 PDF</span>
                    <span class="file-type-badge doc-badge">📝 DOC</span>
                    <span class="file-type-badge excel-badge">📊 EXCEL</span>
                    <span class="file-type-badge img-badge">🖼️ IMG</span>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="cancelBtn">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- CREATE FOLDER MODAL - Modal for creating new folders in the document management system -->
<div id="createFolderModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Create New Folder</h3>
                <small>Enter a name for your new folder</small>
            </div>
            <button class="modal-close" onclick="closeCreateFolderModal()">✕</button>
        </div>
        <div class="modal-body">
            <input type="text" id="folderNameInput" placeholder="Enter folder name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeCreateFolderModal()">Cancel</button>
            <button type="button" class="btn-primary" onclick="confirmCreateFolder()">Create Folder</button>
        </div>
    </div>
</div>

</body>
</html>
