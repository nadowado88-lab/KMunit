// Settings Modal Functions

function openSettingsModal() {
    const modal = document.getElementById('settingsModal');
    if (modal) {
        modal.style.display = 'flex';
        // Set checkbox to current dark mode state
        const checkbox = document.getElementById('darkModeToggle');
        if (checkbox) {
            checkbox.checked = document.documentElement.classList.contains('dark-mode');
        }
    }
}

function closeSettingsModal() {
    const modal = document.getElementById('settingsModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function toggleDarkMode() {
    const html = document.documentElement;
    const checkbox = document.getElementById('darkModeToggle');
    
    if (checkbox.checked) {
        html.classList.add('dark-mode');
        localStorage.setItem('darkMode', 'enabled');
    } else {
        html.classList.remove('dark-mode');
        localStorage.setItem('darkMode', 'disabled');
    }
}

// Initialize dark mode on page load
function initDarkMode() {
    const darkModeEnabled = localStorage.getItem('darkMode') === 'enabled';
    const html = document.documentElement;
    const checkbox = document.getElementById('darkModeToggle');
    
    if (darkModeEnabled) {
        html.classList.add('dark-mode');
        if (checkbox) {
            checkbox.checked = true;
        }
    } else {
        html.classList.remove('dark-mode');
        if (checkbox) {
            checkbox.checked = false;
        }
    }
}

// Close modal when clicking outside
function setupSettingsModalBackdrop() {
    const modal = document.getElementById('settingsModal');
    if (modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeSettingsModal();
            }
        });
    }
}

// Export functions
window.openSettingsModal = openSettingsModal;
window.closeSettingsModal = closeSettingsModal;
window.toggleDarkMode = toggleDarkMode;
window.initDarkMode = initDarkMode;
window.setupSettingsModalBackdrop = setupSettingsModalBackdrop;
