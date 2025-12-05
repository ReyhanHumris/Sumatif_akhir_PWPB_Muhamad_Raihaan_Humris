(function () {
    const root = document.documentElement;
    const fallback = root.dataset.theme || 'light';

    async function applyTheme() {
        try {
            const response = await fetch('api/get-theme.php', { cache: 'no-store' });
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();
            const mode = data.theme === 'dark' ? 'dark' : 'light';
            root.setAttribute('data-theme', mode);
        } catch (error) {
            console.warn('Gagal memuat tema, gunakan default.', error);
            root.setAttribute('data-theme', fallback || 'light');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', applyTheme);
    } else {
        applyTheme();
    }
})();

