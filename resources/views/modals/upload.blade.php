<div id="uploadModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Upload Document</h3>
                <small>Drag and drop files here or browse</small>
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
                <input type="file" id="file-input" multiple accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/png,image/jpeg,.pdf,.docx,.doc,.xlsx,.xls,.png,.jpg,.jpeg" style="display: none;" />
            </div>

            <!-- Upload Progress Section -->
            <div id="uploadProgress" style="display: none; margin-top: 20px; flex-direction: column; gap: 10px;"></div>

            <div class="file-types">
                <p class="file-types-label">Supported formats:</p>
                <div class="file-type-list">
                    <span>.pdf</span>
                    <span>.docx</span>
                    <span>.doc</span>
                    <span>.xlsx</span>
                    <span>.xls</span>
                    <span>.png</span>
                    <span>.jpg</span>
                    <span>.jpeg</span>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="cancelBtn">Cancel</button>
            </div>
        </div>
    </div>
</div>
