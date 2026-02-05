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