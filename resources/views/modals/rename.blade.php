
<div id="renameModal" class="modal-backdrop" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Rename Document</h3>
                <small>Enter a new name for your document</small>
            </div>
            <button class="modal-close" onclick="closeRenameModal()">✕</button>
        </div>

        <div class="modal-body">
            <input type="text" id="renameInput" placeholder="Enter new name">
        </div>

        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeRenameModal()">Cancel</button>
            <button class="btn-primary" onclick="confirmRename()">Rename</button>
        </div>
    </div>
</div>
