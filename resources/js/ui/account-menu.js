// Account Menu Dropdown Functions

let activeAccountDropdown = null;

function toggleAccountMenu(event) {
    event.stopPropagation();
    
    // Find the account dropdown in the same container
    const container = event.target.closest('.account-menu');
    if (!container) return;
    
    const dropdown = container.querySelector('.account-dropdown');
    if (!dropdown) return;
    
    // Close previously open dropdown
    if (activeAccountDropdown && activeAccountDropdown !== dropdown) {
        activeAccountDropdown.classList.remove('active');
    }
    
    // Toggle current dropdown
    dropdown.classList.toggle('active');
    
    if (dropdown.classList.contains('active')) {
        activeAccountDropdown = dropdown;
    } else {
        activeAccountDropdown = null;
    }
}

function closeAccountMenu() {
    const dropdowns = document.querySelectorAll('.account-dropdown.active');
    dropdowns.forEach(dropdown => {
        dropdown.classList.remove('active');
    });
    activeAccountDropdown = null;
}

function handleLogout() {
    // Open the logout confirmation modal
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.style.display = 'flex';
    }
    closeAccountMenu();
}

function confirmLogout() {
    // Create a form element to submit the logout request
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/logout';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.account-menu')) {
        closeAccountMenu();
    }
});

// Export functions
window.toggleAccountMenu = toggleAccountMenu;
window.closeAccountMenu = closeAccountMenu;
window.handleLogout = handleLogout;
window.confirmLogout = confirmLogout;
