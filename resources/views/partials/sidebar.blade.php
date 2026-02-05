<div class="sidebar">
    <div class="sidebar-header">
        <h2>Knowledge Management Unit</h2>
        <div class="top-bar-right">
            <button class="round-btn notification-btn"><i class="bi bi-bell-fill"></i></button>
            <div class="account-menu">
                <button class="round-btn account-btn" onclick="toggleAccountMenu(event)"><i class="bi bi-person-fill"></i></button>
                <div class="account-dropdown" id="accountDropdownMobile">
                    <button class="account-menu-item" onclick="handleLogout()">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
            <button class="sidebar-toggle" onclick="toggleSidebar()" title="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>
    <p class="subtitle">Welcome back, {{ Auth::user()->name }}!</p>
    
    <button class="upload-btn" onclick="document.getElementById('uploadModal').style.display = 'flex'">Upload Document</button>

    <div class="sidebar-nav">
        <button class="nav-btn active" data-filter="all">All Documents</button>
        <button class="nav-btn" data-filter="recent"><i class="bi bi-clock"></i>&nbsp;&nbsp;Recent</button>
        <button class="nav-btn" data-filter="starred"><i class="bi bi-star"></i>&nbsp;&nbsp;Starred</button>
        <button class="nav-btn" data-filter="trash"><i class="bi bi-trash"></i>&nbsp;&nbsp;Trash</button>

        <div class="folder-label">Folders</div>
        <button class="nav-btn" data-filter="projects"><i class="bi bi-folder" style="color: blue;"></i>&nbsp;&nbsp;Projects</button>
        <button class="nav-btn" data-filter="contracts"><i class="bi bi-folder" style="color: blue;"></i>&nbsp;&nbsp;Contracts</button>
        <button class="nav-btn" data-filter="invoices"><i class="bi bi-folder" style="color: blue;"></i>&nbsp;&nbsp;Invoices</button>
        <button class="nav-btn" data-filter="reports"><i class="bi bi-folder" style="color: blue;"></i>&nbsp;&nbsp;Reports</button>
        <button class="nav-btn" onclick="openCreateFolderModal()"><i class="bi bi-plus" style="color: blue;"></i>&nbsp;&nbsp; New Folder</button>
    </div>

    <div class="sidebar-bottom">
        <button class="settings-btn" onclick="openSettingsModal()"><i class="bi bi-gear"></i> Settings</button>
    </div>
</div>
