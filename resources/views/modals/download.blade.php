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