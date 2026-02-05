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