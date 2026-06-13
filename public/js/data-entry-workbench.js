(function () {
    const board = document.getElementById('entry-board');
    if (!board) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    let draggedCard = null;
    let pendingSubmitItemId = null;

    board.querySelectorAll('.entry-card[draggable="true"]').forEach((card) => {
        card.addEventListener('dragstart', (e) => {
            draggedCard = card;
            card.classList.add('opacity-50');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', card.dataset.itemId);
        });

        card.addEventListener('dragend', () => {
            card.classList.remove('opacity-50');
            draggedCard = null;
        });
    });

    board.querySelectorAll('.entry-column[data-status]').forEach((column) => {
        column.addEventListener('dragover', (e) => {
            e.preventDefault();
            column.classList.add('entry-column--over');
            e.dataTransfer.dropEffect = 'move';
        });

        column.addEventListener('dragleave', () => {
            column.classList.remove('entry-column--over');
        });

        column.addEventListener('drop', async (e) => {
            e.preventDefault();
            column.classList.remove('entry-column--over');

            if (!draggedCard) return;

            const fromStatus = draggedCard.dataset.status;
            const toStatus = column.dataset.status;

            if (fromStatus === toStatus) return;

            const allowed = {
                todo: ['doing'],
                doing: ['todo', 'submitted'],
                submitted: [],
            };

            if (!allowed[fromStatus]?.includes(toStatus)) {
                showError(`Cannot move from ${fromStatus} to ${toStatus}.`);
                return;
            }

            const itemId = draggedCard.dataset.itemId;

            if (toStatus === 'submitted') {
                pendingSubmitItemId = itemId;
                const modal = document.getElementById('submitModal' + itemId);
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
                return;
            }

            await updateStatus(itemId, toStatus);
        });
    });

    board.querySelectorAll('[data-drag-start]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const itemId = btn.dataset.itemId;
            await updateStatus(itemId, 'doing');
        });
    });

    async function updateStatus(itemId, status, extra = {}) {
        clearError();
        setLoading(true);

        try {
            const body = new URLSearchParams({ status, _token: csrf, ...extra });
            const res = await fetch(`/entry-queue/${itemId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body,
            });

            if (!res.ok) {
                const data = await res.json().catch(() => ({}));
                throw new Error(data.message || 'Could not update status.');
            }

            window.location.reload();
        } catch (err) {
            showError(err.message || 'Could not update status.');
        } finally {
            setLoading(false);
        }
    }

    window.confirmEntrySubmit = async function (form) {
        const itemId = form.dataset.itemId;
        const externalRef = form.querySelector('[name="external_reference"]')?.value?.trim();
        if (!externalRef) {
            showError('Agent short code is required.');
            return false;
        }

        const notes = form.querySelector('[name="notes"]')?.value || '';
        await updateStatus(itemId, 'submitted', {
            external_reference: externalRef,
            notes,
        });
        return false;
    };

    window.confirmEntryInvalid = async function (form) {
        const itemId = form.dataset.itemId;
        const reason = form.querySelector('[name="invalid_reason"]')?.value?.trim();
        if (!reason) {
            showError('A reason is required when marking invalid.');
            return false;
        }

        await updateStatus(itemId, 'invalid', {
            invalid_reason: reason,
        });
        return false;
    };

    function showError(message) {
        let alert = document.getElementById('entry-board-error');
        if (!alert) {
            alert = document.createElement('div');
            alert.id = 'entry-board-error';
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = '<span></span><button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            board.parentElement.insertBefore(alert, board);
        }
        alert.querySelector('span').textContent = message;
    }

    function clearError() {
        document.getElementById('entry-board-error')?.remove();
    }

    function setLoading(loading) {
        board.classList.toggle('pe-none', loading);
        board.classList.toggle('opacity-75', loading);
    }
})();
