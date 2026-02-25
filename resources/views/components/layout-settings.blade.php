<?php
/**
 * Create this file as: resources/views/components/layout-settings.blade.php
 * This component can be included in any blade file to apply the layout settings
 */
?>

<!-- Layout Settings Component -->
<script>
// Initialize layout settings for this page
document.addEventListener('DOMContentLoaded', function() {
    // Apply saved settings immediately
    applyLayoutSettings();
    
    // Listen for settings changes
    window.addEventListener('storage', function(e) {
        if (e.key === 'adminLayoutSettings') {
            applyLayoutSettings();
        }
    });
});

function applyLayoutSettings() {
    const savedSettings = localStorage.getItem('adminLayoutSettings');
    const settings = savedSettings ? JSON.parse(savedSettings) : getDefaultSettings();
    
    // Apply theme
    applyThemeToPage(settings.theme);
    
    // Apply color scheme
    applyColorSchemeToPage(settings.accentColor);
    
    // Apply layout modifications
    applyLayoutModifications(settings);
}

function getDefaultSettings() {
    return {
        theme: 'light',
        accentColor: 'blue',
        navStyle: 'gradient',
        autoClose: true,
        showBadges: true,
        compactView: false,
        dashboardLayout: 'grid',
        desktopNotifications: true,
        soundAlerts: false,
        emailSummaries: true,
        showQuickActions: true,
        refreshRate: '30seconds',
        itemsPerPage: '25'
    };
}

function applyThemeToPage(theme) {
    const html = document.documentElement;
    html.removeAttribute('data-theme');
    
    if (theme === 'dark') {
        html.setAttribute('data-theme', 'dark');
    } else if (theme === 'light') {
        html.setAttribute('data-theme', 'light');
    } else if (theme === 'auto') {
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            html.setAttribute('data-theme', 'dark');
        } else {
            html.setAttribute('data-theme', 'light');
        }
    }
}

function applyColorSchemeToPage(accentColor) {
    const colorPalettes = {
        blue: {
            primary: '#3b82f6',
            secondary: '#1e40af',
            light: '#dbeafe',
            accent: '#60a5fa',
            gradient: 'linear-gradient(to right, #2563eb, #3b82f6)'
        },
        purple: {
            primary: '#7c3aed',
            secondary: '#5b21b6',
            light: '#e9d5ff',
            accent: '#a855f7',
            gradient: 'linear-gradient(to right, #6d28d9, #7c3aed)'
        },
        green: {
            primary: '#059669',
            secondary: '#047857',
            light: '#d1fae5',
            accent: '#34d399',
            gradient: 'linear-gradient(to right, #047857, #059669)'
        },
        red: {
            primary: '#dc2626',
            secondary: '#b91c1c',
            light: '#fee2e2',
            accent: '#f87171',
            gradient: 'linear-gradient(to right, #b91c1c, #dc2626)'
        },
        indigo: {
            primary: '#4f46e5',
            secondary: '#3730a3',
            light: '#e0e7ff',
            accent: '#6366f1',
            gradient: 'linear-gradient(to right, #3730a3, #4f46e5)'
        },
        teal: {
            primary: '#0d9488',
            secondary: '#0f766e',
            light: '#ccfbf1',
            accent: '#2dd4bf',
            gradient: 'linear-gradient(to right, #0f766e, #0d9488)'
        },
        orange: {
            primary: '#ea580c',
            secondary: '#c2410c',
            light: '#fed7aa',
            accent: '#fb923c',
            gradient: 'linear-gradient(to right, #c2410c, #ea580c)'
        },
        pink: {
            primary: '#db2777',
            secondary: '#be185d',
            light: '#fce7f3',
            accent: '#ec4899',
            gradient: 'linear-gradient(to right, #be185d, #db2777)'
        }
    };

    const palette = colorPalettes[accentColor] || colorPalettes.blue;
    const root = document.documentElement;
    
    // Apply CSS custom properties
    root.style.setProperty('--admin-primary', palette.primary);
    root.style.setProperty('--admin-secondary', palette.secondary);
    root.style.setProperty('--admin-light', palette.light);
    root.style.setProperty('--admin-accent', palette.accent);
    root.style.setProperty('--admin-gradient', palette.gradient);
    
    // Update existing elements
    updatePageColors(palette);
}

function updatePageColors(palette) {
    // Update buttons with primary color classes
    const primaryButtons = document.querySelectorAll('.bg-blue-600, .bg-purple-600, .bg-primary, [class*="bg-"][class*="600"]');
    primaryButtons.forEach(btn => {
        if (btn.classList.contains('bg-blue-600') || btn.classList.contains('bg-purple-600') || btn.classList.contains('bg-primary')) {
            btn.style.backgroundColor = palette.primary;
            btn.style.borderColor = palette.primary;
        }
    });

    // Update text colors
    const textElements = document.querySelectorAll('.text-blue-600, .text-purple-600, .text-primary');
    textElements.forEach(el => {
        el.style.color = palette.primary;
    });

    // Update borders
    const borderElements = document.querySelectorAll('.border-blue-600, .border-purple-600, .border-primary');
    borderElements.forEach(el => {
        el.style.borderColor = palette.primary;
    });

    // Update navigation if present
    const navElements = document.querySelectorAll('nav[style*="var(--nav-bg)"], .nav-gradient');
    navElements.forEach(nav => {
        nav.style.background = palette.gradient;
    });

    // Update badges and status indicators
    const badges = document.querySelectorAll('.bg-blue-100, .bg-purple-100');
    badges.forEach(badge => {
        badge.style.backgroundColor = palette.light;
        badge.style.color = palette.secondary;
    });
}

function applyLayoutModifications(settings) {
    // Apply compact view
    if (settings.compactView) {
        document.body.classList.add('compact-mode');
    } else {
        document.body.classList.remove('compact-mode');
    }

    // Apply dashboard layout
    const dashboardElements = document.querySelectorAll('.dashboard-grid, .dashboard-layout');
    dashboardElements.forEach(el => {
        el.className = el.className.replace(/layout-\w+/, '');
        el.classList.add(`layout-${settings.dashboardLayout}`);
    });

    // Hide/show badges
    const badges = document.querySelectorAll('.notification-badge, .status-badge');
    badges.forEach(badge => {
        badge.style.display = settings.showBadges ? 'inline-flex' : 'none';
    });

    // Hide/show quick actions
    const quickActions = document.querySelectorAll('.quick-actions, .quick-action-btn');
    quickActions.forEach(action => {
        action.style.display = settings.showQuickActions ? 'block' : 'none';
    });

    // Apply high contrast if enabled
    if (settings.highContrast) {
        document.body.classList.add('high-contrast');
    } else {
        document.body.classList.remove('high-contrast');
    }

    // Apply large text if enabled
    if (settings.largeText) {
        document.body.classList.add('large-text');
    } else {
        document.body.classList.remove('large-text');
    }

    // Apply reduced animations if enabled
    if (settings.reduceAnimations) {
        document.body.classList.add('reduced-animations');
    } else {
        document.body.classList.remove('reduced-animations');
    }
}

// Utility function to get current settings
function getCurrentSettings() {
    const savedSettings = localStorage.getItem('adminLayoutSettings');
    return savedSettings ? JSON.parse(savedSettings) : getDefaultSettings();
}

// Function to update a specific setting
function updateSetting(key, value) {
    const settings = getCurrentSettings();
    settings[key] = value;
    localStorage.setItem('adminLayoutSettings', JSON.stringify(settings));
    applyLayoutSettings();
}
</script>

<style>
/* Layout modification classes */
.compact-mode {
    --spacing-scale: 0.75;
}

.compact-mode .p-6 {
    padding: calc(1.5rem * var(--spacing-scale));
}

.compact-mode .p-4 {
    padding: calc(1rem * var(--spacing-scale));
}

.compact-mode .space-y-6 > * + * {
    margin-top: calc(1.5rem * var(--spacing-scale));
}

.compact-mode .space-y-4 > * + * {
    margin-top: calc(1rem * var(--spacing-scale));
}

/* Dashboard layout classes */
.layout-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.layout-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.layout-compact {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.layout-card {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

/* High contrast mode */
.high-contrast {
    filter: contrast(150%) brightness(1.1);
}

.high-contrast * {
    border-width: 2px !important;
}

/* Large text mode */
.large-text {
    font-size: 1.125em;
}

.large-text .text-sm {
    font-size: 1rem;
}

.large-text .text-xs {
    font-size: 0.875rem;
}

/* Reduced animations */
.reduced-animations *,
.reduced-animations *::before,
.reduced-animations *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
}

/* Color scheme utilities */
.btn-primary {
    background-color: var(--admin-primary, #3b82f6);
    border-color: var(--admin-primary, #3b82f6);
    color: white;
}

.btn-primary:hover {
    background-color: var(--admin-secondary, #1e40af);
    border-color: var(--admin-secondary, #1e40af);
}

.btn-secondary {
    background-color: transparent;
    border-color: var(--admin-primary, #3b82f6);
    color: var(--admin-primary, #3b82f6);
}

.btn-secondary:hover {
    background-color: var(--admin-light, #dbeafe);
}

.text-accent {
    color: var(--admin-primary, #3b82f6);
}

.bg-accent {
    background-color: var(--admin-primary, #3b82f6);
}

.border-accent {
    border-color: var(--admin-primary, #3b82f6);
}

.bg-accent-light {
    background-color: var(--admin-light, #dbeafe);
}

/* Navigation gradient utility */
.nav-gradient {
    background: var(--admin-gradient, linear-gradient(to right, #2563eb, #3b82f6));
}

/* Badge colors that adapt to theme */
.badge-primary {
    background-color: var(--admin-light, #dbeafe);
    color: var(--admin-secondary, #1e40af);
}

/* Status indicators */
.status-active {
    background-color: #dcfce7;
    color: #166534;
}

.status-inactive {
    background-color: #fef3c7;
    color: #92400e;
}

.status-suspended {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Dark theme status indicators */
[data-theme="dark"] .status-active {
    background-color: #14532d;
    color: #bbf7d0;
}

[data-theme="dark"] .status-inactive {
    background-color: #92400e;
    color: #fed7aa;
}

[data-theme="dark"] .status-suspended {
    background-color: #991b1b;
    color: #fecaca;
}

/* Responsive grid adjustments */
@media (max-width: 768px) {
    .layout-grid {
        grid-template-columns: 1fr;
    }
    
    .layout-compact {
        grid-template-columns: 1fr;
    }
    
    .layout-card {
        grid-template-columns: 1fr;
    }
}

/* Focus indicators that match theme */
*:focus {
    outline: 2px solid var(--admin-accent, #60a5fa);
    outline-offset: 2px;
}

/* Custom scrollbar that adapts to theme */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: var(--bg-primary, #f8fafc);
}

::-webkit-scrollbar-thumb {
    background: var(--admin-light, #dbeafe);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--admin-accent, #60a5fa);
}

[data-theme="dark"] ::-webkit-scrollbar-track {
    background: var(--bg-primary, #111827);
}

[data-theme="dark"] ::-webkit-scrollbar-thumb {
    background: #4b5563;
}

[data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
    background: var(--admin-accent, #60a5fa);
}
</style>