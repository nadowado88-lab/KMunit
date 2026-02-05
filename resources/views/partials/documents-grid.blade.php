<div class="grid-controls">
    <div class="view-toggle">
        <button class="view-toggle-btn active" data-view="grid" onclick="toggleViewMode('grid')" title="Grid view">
            <i class="bi bi-grid-3x3-gap"></i>
        </button>
        <button class="view-toggle-btn" data-view="list" onclick="toggleViewMode('list')" title="List view">
            <i class="bi bi-list-ul"></i>
        </button>
    </div>
</div>

<div class="doc-grid">
    <!-- DOCUMENT ITEM - Q4 Financial Report (PDF) -->
    <div class="doc" data-tags="reports recent">
        <button class="doc-star-btn star-btn" title="Add to starred"><i class="bi bi-star-fill"></i></button>
        <span class="file-pdf-icon"><i class="bi bi-filetype-pdf"></i></span>
        <p title="Q4 Financial Report">Q4 Financial Report</p>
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
        <p title="Project Proposal">Project Proposal</p>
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
        <p title="Budget Analysis">Budget Analysis</p>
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
        <p title="Contract Agreement">Contract Agreement</p>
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
        <p title="Meeting Notes">Meeting Notes</p>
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
        <p title="Sales Data 2024">Sales Data 2024</p>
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