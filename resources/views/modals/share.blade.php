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
