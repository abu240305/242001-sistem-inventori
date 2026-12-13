<script>
    (function () {
        window.__applyInventoriTheme = function (mode) {
            const m = mode || localStorage.getItem('theme') || 'system';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const useDark = m === 'dark' || (m === 'system' && prefersDark);
            document.documentElement.classList.toggle('dark', useDark);
        };

        window.__applyInventoriTheme();

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
            if ((localStorage.getItem('theme') || 'system') === 'system') {
                window.__applyInventoriTheme('system');
                window.dispatchEvent(new CustomEvent('inventori-theme-sync'));
            }
        });
    })();
</script>
