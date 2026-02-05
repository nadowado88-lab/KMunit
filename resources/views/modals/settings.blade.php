<div id="settingsModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h3>Settings</h3>
                <small>Customize your experience</small>
            </div>
            <button class="modal-close" onclick="closeSettingsModal()">✕</button>
        </div>
        <div class="modal-body">
            <div style="margin-bottom: 20px;">
                <h4 style="margin-bottom: 12px; color: var(--secondary-color); font-size: 14px;">Appearance</h4>
                
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: var(--gray-50); border-radius: var(--border-radius-sm); border: 1px solid var(--gray-100);">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="bi bi-moon" style="font-size: 18px; color: var(--primary-color);"></i>
                        <div>
                            <p style="margin: 0; font-weight: 500; color: var(--secondary-color);">Dark Mode</p>
                            <small style="color: var(--text-muted); display: block; margin-top: 2px;">Enable dark theme</small>
                        </div>
                    </div>
                    <label class="dark-mode-toggle">
                        <input type="checkbox" id="darkModeToggle" onchange="toggleDarkMode()">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>

            <hr style="border: none; border-top: 1px solid var(--gray-100); margin: 15px 0;">

            <div style="margin-bottom: 15px;">
                <h4 style="margin-bottom: 12px; color: var(--secondary-color); font-size: 14px;">About</h4>
                <p style="color: var(--text-muted); font-size: 13px; margin: 0;">Knowledge Management Unit v1.0</p>
                <p style="color: var(--text-muted); font-size: 13px; margin: 8px 0 0 0;">A modern document management system</p>
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeSettingsModal()">Close</button>
        </div>
    </div>
</div>
