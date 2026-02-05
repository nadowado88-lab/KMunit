<div id="logoutModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Confirm Logout</h3>
                <small>You will be logged out of your account</small>
            </div>
            <button class="modal-close-btn" onclick="closeModal('logoutModal')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to logout? You will need to login again to access your documents.</p>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal('logoutModal')">Cancel</button>
            <button class="btn-delete" onclick="confirmLogout()">Logout</button>
        </div>
    </div>
</div>
