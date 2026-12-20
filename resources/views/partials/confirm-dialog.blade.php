<dialog
    id="fh-confirm-dialog"
    aria-labelledby="fh-confirm-title"
    aria-describedby="fh-confirm-message"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-lg border border-line bg-surface p-6 text-ink backdrop:bg-black/50"
>
    <h2 id="fh-confirm-title" class="text-base font-semibold text-ink">Konfirmasi tindakan</h2>
    <p id="fh-confirm-message" class="mt-2 text-sm leading-relaxed text-muted"></p>

    <div class="mt-6 flex items-center justify-end gap-2.5">
        <button
            type="button"
            data-confirm-cancel
            class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle"
        >
            Tidak
        </button>
        <button
            type="button"
            data-confirm-accept
            class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-rose-700 dark:bg-rose-500 dark:text-white dark:hover:bg-rose-400"
        >
            Ya, lanjutkan
        </button>
    </div>
</dialog>

<script>
    (() => {
        if (window.__fhConfirmReady) return;
        window.__fhConfirmReady = true;

        const dialog = document.getElementById('fh-confirm-dialog');
        if (!dialog || typeof dialog.showModal !== 'function') return;

        const titleEl = document.getElementById('fh-confirm-title');
        const messageEl = document.getElementById('fh-confirm-message');
        const acceptBtn = dialog.querySelector('[data-confirm-accept]');
        const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
        let pendingForm = null;

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.dataset.confirmMessage) return;

            event.preventDefault();
            pendingForm = form;
            titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
            messageEl.textContent = form.dataset.confirmMessage;
            acceptBtn.textContent = form.dataset.confirmLabel || 'Ya, lanjutkan';
            dialog.showModal();
        });

        cancelBtn.addEventListener('click', () => {
            pendingForm = null;
            dialog.close();
        });

        acceptBtn.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            pendingForm = null;
            dialog.close();
            formToSubmit.submit();
        });

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                pendingForm = null;
                dialog.close();
            }
        });
    })();
</script>