document.addEventListener('DOMContentLoaded', function () {
    if (! window.location.pathname.startsWith('/admin')) return;

    let lastExportAttempt = null;
    let isPolling = false;
    const pollInterval = 2000; // 2s
    let pollTimer = null;

    const observer = new MutationObserver(function (mutationsList) {
        for (const mutation of mutationsList) {
            for (const node of mutation.addedNodes) {
                if (node.nodeType === 1 && node.matches && node.matches('.filament-modal')) {
                    const modal = node;
                    const heading = modal.querySelector('.filament-modal-heading');
                    if (heading && /export/i.test(heading.textContent)) {
                        const submitBtn = modal.querySelector('button[type="submit"], button.filament-modal-submit-button');
                        if (submitBtn) {
                            submitBtn.addEventListener('click', function () {
                                lastExportAttempt = new Date().toISOString();
                                // Show progress modal immediately for sync exports
                                if (!document.getElementById('export-progress-overlay')) {
                                    createProgressModal();
                                    // set initial 5% to show activity
                                    const fill = document.getElementById('export-progress-fill');
                                    const text = document.getElementById('export-progress-text');
                                    if (fill) fill.style.width = '5%';
                                    if (text) text.textContent = '...';
                                }
                            }, { once: true });
                        }
                    }
                }
            }
            for (const node of mutation.removedNodes) {
                if (node.nodeType === 1 && node.matches && node.matches('.filament-modal')) {
                    if (lastExportAttempt && !isPolling) {
                        startPolling(lastExportAttempt);
                    }
                }
            }
        }
    });

    observer.observe(document.body, { childList: true, subtree: true });

    function createProgressModal() {
        // Overlay
        const overlay = document.createElement('div');
        overlay.id = 'export-progress-overlay';
        overlay.style.position = 'fixed';
        overlay.style.inset = '0';
        overlay.style.background = 'rgba(0,0,0,0.5)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = '99999';

        // Modal
        const modal = document.createElement('div');
        modal.style.background = '#fff';
        modal.style.padding = '20px';
        modal.style.borderRadius = '8px';
        modal.style.width = '360px';
        modal.style.textAlign = 'center';
        modal.style.boxShadow = '0 10px 30px rgba(0,0,0,0.2)';

        const title = document.createElement('h3');
        title.textContent = 'Export en cours...';
        title.style.marginBottom = '12px';
        modal.appendChild(title);

        const progressContainer = document.createElement('div');
        progressContainer.style.width = '100%';
        progressContainer.style.height = '18px';
        progressContainer.style.background = '#f1f5f9';
        progressContainer.style.borderRadius = '9px';
        progressContainer.style.overflow = 'hidden';
        progressContainer.style.marginBottom = '8px';

        const progressFill = document.createElement('div');
        progressFill.id = 'export-progress-fill';
        progressFill.style.height = '100%';
        progressFill.style.width = '0%';
        progressFill.style.background = '#10b981';
        progressFill.style.transition = 'width 0.5s ease';

        progressContainer.appendChild(progressFill);
        modal.appendChild(progressContainer);

        const progressText = document.createElement('div');
        progressText.id = 'export-progress-text';
        progressText.textContent = '0%';
        progressText.style.fontSize = '14px';
        modal.appendChild(progressText);

        overlay.appendChild(modal);
        document.body.appendChild(overlay);
    }

    function removeProgressModal() {
        const overlay = document.getElementById('export-progress-overlay');
        if (overlay) overlay.remove();
    }

    async function startPolling(since) {
        isPolling = true;
        if (!document.getElementById('export-progress-overlay')) {
            createProgressModal();
        }

        pollTimer = setInterval(async () => {
            try {
                const res = await fetch(`/admin/contacts/export-status/latest?since=${encodeURIComponent(since)}`, { credentials: 'same-origin' });
                const data = await res.json();
                if (data.exists) {
                    const processed = data.processed_rows ?? 0;
                    const total = data.total_rows ?? 1;
                    let percent = Math.round((processed / Math.max(1, total)) * 100);
                    if (percent > 100) percent = 100;

                    const fill = document.getElementById('export-progress-fill');
                    const text = document.getElementById('export-progress-text');
                    if (fill) fill.style.width = percent + '%';
                    if (text) text.textContent = percent + '%';

                    if (data.completed_at) {
                        clearInterval(pollTimer);
                        isPolling = false;
                        // Small delay to ensure file is available
                        setTimeout(() => {
                            removeProgressModal();
                            const url = `/admin/contacts/export-download/${data.id}`;
                            window.open(url, '_blank');
                        }, 800);
                    }
                }
            } catch (e) {
                console.error('Error polling export status', e);
            }
        }, pollInterval);
    }
});
