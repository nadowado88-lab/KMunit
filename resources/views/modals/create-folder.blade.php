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