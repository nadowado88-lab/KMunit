// Logout Modal Functions

function setupLogoutModalBackdrop() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModal('logoutModal');
            }
        });
    }
}

// Export functions
window.setupLogoutModalBackdrop = setupLogoutModalBackdrop;
