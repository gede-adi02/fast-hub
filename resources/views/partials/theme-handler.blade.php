<script>
    (() => {
        const root = document.documentElement;
        const buttons = document.querySelectorAll('[data-theme-toggle]');

        const syncButtons = () => {
            const isDark = root.classList.contains('dark');
            buttons.forEach((btn) => {
                btn.setAttribute('aria-pressed', String(isDark));
                btn.setAttribute('aria-label', isDark ? 'Ubah ke mode terang' : 'Ubah ke mode malam');
            });
        };

        syncButtons();

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const nextDark = !root.classList.contains('dark');
                root.classList.toggle('dark', nextDark);
                try {
                    localStorage.setItem('fasthub-theme', nextDark ? 'dark' : 'light');
                } catch (_) {}
                syncButtons();
            });
        });
    })();
</script>