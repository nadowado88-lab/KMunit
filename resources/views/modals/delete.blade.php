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
