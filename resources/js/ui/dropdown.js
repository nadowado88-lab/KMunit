// More Actions Dropdown Functionality

function toggleMoreActions(btn) {
    console.log('toggleMoreActions called with button:', btn);
    
    const docActions = btn.closest('.doc-actions');
    console.log('doc-actions found:', docActions);
    
    const dropdown = docActions ? docActions.querySelector('.more-actions-dropdown') : null;
    console.log('dropdown found:', dropdown);
    
    if (!dropdown) {
        console.error('Dropdown not found! Button:', btn);
        return;
    }
    
    const isActive = dropdown.classList.contains('show');
    console.log('Dropdown is currently visible:', isActive);
    
    // Close all other dropdowns
    document.querySelectorAll('.more-actions-dropdown.show').forEach(d => {
        if (d !== dropdown) {
            d.classList.remove('show');
        }
    });
    
    // Toggle this dropdown
    if (isActive) {
        dropdown.classList.remove('show');
        console.log('Dropdown closed');
    } else {
        // Position the dropdown using fixed positioning
        const btnRect = btn.getBoundingClientRect();
        dropdown.style.position = 'fixed';
        dropdown.style.top = (btnRect.top - dropdown.offsetHeight - 10) + 'px';
        dropdown.style.left = (btnRect.left - 150) + 'px'; // Align to the right
        
        dropdown.classList.add('show');
        console.log('Dropdown opened at position:', dropdown.style.top, dropdown.style.left);
    }
}

// Close dropdown when clicking outside
function setupDropdownOutsideClick() {
    document.addEventListener('click', function(event) {
        // Don't close if clicking inside doc-actions (buttons, dropdowns, modals)
        if (!event.target.closest('.doc-actions') && !event.target.closest('.modal-content')) {
            document.querySelectorAll('.more-actions-dropdown.show').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
    
    // Keep dropdown open when hovering over it, close when leaving entirely
    document.addEventListener('mouseenter', function(event) {
        const dropdown = event.target.closest('.more-actions-dropdown');
        if (dropdown && dropdown.classList.contains('show')) {
            // Keep it open - do nothing
            return;
        }
    }, true);
    
    document.addEventListener('mouseleave', function(event) {
        const dropdown = event.target.closest('.more-actions-dropdown');
        if (dropdown && dropdown.classList.contains('show')) {
            // Check if mouse is still over the dropdown or its button
            const btn = dropdown.closest('.doc-actions').querySelector('.more-btn');
            const mouseOverDropdown = event.relatedTarget && dropdown.contains(event.relatedTarget);
            const mouseOverBtn = event.relatedTarget && btn.contains(event.relatedTarget);
            
            // Only close if mouse left both the dropdown AND the button
            if (!mouseOverDropdown && !mouseOverBtn) {
                dropdown.classList.remove('show');
            }
        }
    }, true);
}

// Export functions
window.toggleMoreActions = toggleMoreActions;
window.setupDropdownOutsideClick = setupDropdownOutsideClick;
