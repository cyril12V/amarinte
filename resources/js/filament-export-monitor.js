document.addEventListener('DOMContentLoaded', function () {
    // Only run on admin pages
    if (! window.location.pathname.startsWith('/admin')) return;

    let lastExportAttempt = null;
    let isPolling = false;
    const pollInterval = 2000; // 2s

    // Observe DOM for modal open/close
    const observer = new MutationObserver(function (mutationsList) {
        for (const mutation of mutationsList) {
            for (const node of mutation.addedNodes) {
                if (node.nodeType === 1 && node.matches && node.matches('.filament-modal')) {
                    // Modal opened - look for Export modal
                    const modal = node;
                    const heading = modal.querySelector('.filament-modal-heading');
                    if (heading && /export/i.test(heading.textContent)) {
                        // Attach button listener for submit
                        const submitBtn = modal.querySelector('button[type="submit"], button.filament-modal-submit-button');
                        if (submitBtn) {
                            submitBtn.addEventListener('click', function () {
                                lastExportAttempt = new Date().toISOString();
                            }, { once: true });
                        }
                    }
                }
            }
            for (const node of mutation.removedNodes) {
                if (node.nodeType === 1 && node.matches && node.matches('.filament-modal')) {
                    // Modal closed - if we had an export attempt timestamp, start polling
                    if (lastExportAttempt && !isPolling) {
                        startPolling(lastExportAttempt);
                    }
                }
            }
        }
    });

    observer.observe(document.body, { childList: true, subtree: true });

    function startPolling(since) {
        isPolling = true;
        const interval = setInterval(async () => {
            try {
                const res = await fetch(`/admin/contacts/export-status/latest?since=${encodeURIComponent(since)}`, { credentials: 'same-origin' });
                const data = await res.json();
                if (data.exists) {
                    const progress = Math.round((data.processed_rows / Math.max(1, data.total_rows)) * 100);
                    // Optional: show progress somewhere (console to start)
                    console.log('Export progress', progress, '%');
                    if (data.completed_at) {
                        // Stop polling, trigger download
                        clearInterval(interval);
                        isPolling = false;
                        // Trigger file download
                        const url = `/admin/contacts/export-download/${data.id}`;
                        // open in new tab to trigger download
                        window.open(url, '_blank');
                        lastExportAttempt = null;
                    }
                }
            } catch (e) {
                console.error('Error polling export status', e);
            }
        }, pollInterval);
    }
});
