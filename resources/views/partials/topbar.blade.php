<div class="top-bar">
    <div class="top-bar-left">
        <input type="text" placeholder="Search Document">
        <select class="filter">
            <option>All Files</option>
            <option>PDF</option>
            <option>DOCX</option>
            <option>XLSX</option>
        </select>
    </div>

    <div class="top-bar-right">
        <button class="round-btn notification-btn"><i class="bi bi-bell-fill"></i></button>
        <div class="account-menu">
            <button class="round-btn account-btn" onclick="toggleAccountMenu(event)"><i class="bi bi-person-fill"></i></button>
            <div class="account-dropdown" id="accountDropdown">
                <button class="account-menu-item" onclick="handleLogout()">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </button>
            </div>
        </div>
    </div>
</div>
