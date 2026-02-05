import './bootstrap';
import '../css/app.css';

// ================================
// CORE FUNCTIONALITY
// ================================
import './core/documents.js';
import './core/folders.js';

// ================================
// UI COMPONENTS
// ================================
import './ui/dropdown.js';
import './ui/view-toggle.js';
import './ui/navigation.js';
import './ui/account-menu.js';

// ================================
// FEATURES
// ================================
import './features/search-filter.js';
import './features/drag-drop.js';

// ================================
// MODALS
// ================================
import './modals/modal-manager.js';
import './modals/settings.js';
import './modals/logout.js';

// ================================
// UTILITIES
// ================================
import './utils/helpers.js';

// ================================
// INITIALIZE APP
// ================================
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

