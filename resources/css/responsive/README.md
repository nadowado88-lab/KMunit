# Responsive CSS Modular Structure

This directory contains modular responsive CSS files organized by page components. Each file handles styling for a specific section of the application across all breakpoints.

## File Structure

### Import Hub
- **index.css** - Main file that imports all modular CSS files

### Modular Components (in order of import)

1. **01-global.css**
   - Box-sizing model
   - HTML/body full-screen coverage
   - Main container layout (flexbox)
   - Purpose: Foundational styles for all responsive designs

2. **02-sidebar.css**
   - Sidebar container and collapse feature
   - Header with notification and account buttons
   - Navigation menu layout
   - Bottom section (settings button)
   - Responsive widths across all breakpoints
   - Purpose: Left navigation panel styling

3. **03-main-content.css**
   - Main content area flex layout
   - Documents section container
   - Document headings and typography
   - Purpose: Primary content display area

4. **04-topbar.css**
   - Filter bar controls
   - Search input styling
   - Filter dropdowns
   - Button styling
   - Purpose: Top filter and search controls

5. **05-stats-cards.css**
   - Statistics cards layout
   - Icon, number, label, and badge components
   - Color-coded icons for different stat types
   - Responsive grid (1 col mobile → 2 col tablet → 4 col desktop)
   - Purpose: Key metrics display

6. **06-documents.css**
   - Document grid container
   - Document card styling
   - File type icons
   - View toggle buttons
   - Responsive columns (2 mobile → 3 tablet → 4 desktop)
   - Purpose: Main document display in grid format

7. **07-list-view.css**
   - Alternative list/row layout for documents
   - Icon, name, metadata alignment
   - Right-aligned timestamp/size
   - Purpose: Alternative document display format

8. **08-modals.css**
   - Modal dialog container
   - Header, body, footer sections
   - Form inputs within modals
   - Modal action buttons
   - Purpose: Popup dialogs and confirmations

9. **09-dropdowns.css**
   - Dropdown menu styling
   - Menu item padding and fonts
   - Icon styling within dropdowns
   - Purpose: Context menus and action dropdowns

10. **10-buttons.css**
    - Action buttons (small icon buttons)
    - Star/favorite buttons
    - Responsive sizing across breakpoints
    - Purpose: Small utility buttons for document actions

11. **11-upload.css**
    - Drop zone container
    - Upload icon and text
    - Browse button styling
    - File type badges
    - Purpose: File upload interface

## Breakpoints

All modules follow these consistent breakpoints:

- **Mobile First (320px - 768px)**: Base styles for mobile phones
- **Tablet (768px - 900px)**: Medium adjustments for tablets
- **Compact Mobile (Below 500px)**: Extra small optimization for small phones
- **Desktop (900px+)**: Large screen enhancements and optimizations

## Usage

### Option 1: Import the Hub (Recommended)
```html
<link rel="stylesheet" href="responsive/index.css">
```

### Option 2: Import Specific Modules
```html
<link rel="stylesheet" href="responsive/02-sidebar.css">
<link rel="stylesheet" href="responsive/05-stats-cards.css">
```

## Maintenance Guidelines

- **Modular**: Keep component-specific CSS in its own file
- **Comments**: Each function is labeled with `/* Function: ... */` comments
- **Organization**: Media queries are ordered by breakpoint size within each file
- **Dependencies**: Files don't depend on each other (they're independent modules)
- **Scalability**: Easy to add new components by creating new CSS files

## Adding New Components

1. Create a new file: `12-component-name.css`
2. Include all breakpoints within that file
3. Add import statement to `index.css`
4. Update this README with the new file description

## Design Philosophy

This modular approach provides:
- ✅ **Easy Maintenance**: Find and update styles by component
- ✅ **Clear Organization**: Each file has a specific purpose
- ✅ **Scalability**: Simple to add new components
- ✅ **Reusability**: Components can be imported independently
- ✅ **Documentation**: Self-commenting with functional labels
- ✅ **Responsive**: Consistent breakpoints across all modules
