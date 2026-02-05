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
                <input type="file" id="file-input" multiple accept=".pdf,.docx,.xlsx,.png,.jpg,.jpeg" style="display: none;" />
            </div>

            <!-- Upload Progress Section -->
            <div id="uploadProgress" style="display: none; margin-top: 20px; display: flex; flex-direction: column; gap: 10px;"></div>

            <div class="file-types">
                <p class="file-types-label">Supported formats:</p>
                <div class="file-type-list">
                    <span>.pdf</span>
                    <span>.docx</span>
                    <span>.xlsx</span>
                    <span>.png</span>
                    <span>.jpg</span>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="cancelBtn">Cancel</button>
            </div>
        </div>
    </div>
</div>
