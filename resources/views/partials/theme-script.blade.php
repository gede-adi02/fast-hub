<script>
    (() => {
        try {
            const saved = localStorage.getItem('fasthub-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const useDark = saved === 'dark' || (!saved && prefersDark);
            document.documentElement.classList.toggle('dark', useDark);
        } catch (_) {}
    })();
</script>