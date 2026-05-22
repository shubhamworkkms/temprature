<!-- Theme Switcher -->
<div class="theme-switcher">
    <div class="theme-icon" id="light-mode-btn" title="Light Mode" onclick="updateTheme('light')">
        <i class="fa-solid fa-sun"></i>
    </div>
    <div class="theme-icon" id="dark-mode-btn" title="Dark Mode" onclick="updateTheme('dark')">
        <i class="fa-solid fa-moon"></i>
    </div>
    <div class="theme-icon" id="default-mode-btn" title="System Default" onclick="updateTheme('default')">
        <i class="fa-solid fa-desktop"></i>
    </div>
</div>

<script>
    /**
     * Updates the application theme and persists the choice
     * @param {string} mode - 'light', 'dark', or 'default'
     */
    function updateTheme(mode) {
        const root = document.documentElement;
        const buttons = {
            light: document.getElementById('light-mode-btn'),
            dark: document.getElementById('dark-mode-btn'),
            default: document.getElementById('default-mode-btn')
        };

        // Remove all active states and classes
        Object.values(buttons).forEach(btn => btn?.classList.remove('active'));
        root.classList.remove('dark-mode', 'light-mode');

        if (mode === 'dark') {
            root.classList.add('dark-mode');
            buttons.dark?.classList.add('active');
            localStorage.setItem('kms_theme', 'dark');
        } else if (mode === 'light') {
            root.classList.add('light-mode');
            buttons.light?.classList.add('active');
            localStorage.setItem('kms_theme', 'light');
        } else {
            // Default/System mode
            buttons.default?.classList.add('active');
            localStorage.removeItem('kms_theme');
            
            // Check system preference
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                root.classList.add('dark-mode');
            }
        }
    }

    // Initialize theme on load
    (function() {
        const savedTheme = localStorage.getItem('kms_theme');
        if (savedTheme) {
            updateTheme(savedTheme);
        } else {
            updateTheme('default');
        }

        // Watch for system theme changes if in default mode
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('kms_theme')) {
                updateTheme('default');
            }
        });
    })();
</script>
