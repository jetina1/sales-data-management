(function () {
    const board = document.getElementById('distribute-board');
    if (!board) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    let draggedCard = null;

    board.querySelectorAll('.distribute-card[draggable="true"]').forEach((card) => {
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

    board.querySelectorAll('.officer-drop-zone[data-officer-id]').forEach((zone) => {
        zone.addEventListener('dragover', (e) => {
            if (!draggedCard || draggedCard.dataset.assigned === '1') return;
            e.preventDefault();
            zone.classList.add('officer-drop-zone--over');
            e.dataTransfer.dropEffect = 'move';
        });

        zone.addEventListener('dragleave', () => {
            zone.classList.remove('officer-drop-zone--over');
        });

        zone.addEventListener('drop', async (e) => {
            e.preventDefault();
            zone.classList.remove('officer-drop-zone--over');

            if (!draggedCard || draggedCard.dataset.assigned === '1') return;

            const itemId = draggedCard.dataset.itemId;
            const officerId = zone.dataset.officerId;

            await assignItem(itemId, officerId);
        });
    });

    board.querySelectorAll('[data-unassign]').forEach((button) => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();

            const itemId = button.dataset.itemId;
            if (!itemId) return;

            await unassignItem(itemId);
        });
    });

    const collectDropZone = board.querySelector('[data-collect-drop="1"]');
    if (collectDropZone) {
        collectDropZone.addEventListener('dragover', (e) => {
            if (!draggedCard || draggedCard.dataset.assigned === '0') return;
            e.preventDefault();
            collectDropZone.classList.add('officer-drop-zone--over');
            e.dataTransfer.dropEffect = 'move';
        });

        collectDropZone.addEventListener('dragleave', () => {
            collectDropZone.classList.remove('officer-drop-zone--over');
        });

        collectDropZone.addEventListener('drop', async (e) => {
            e.preventDefault();
            collectDropZone.classList.remove('officer-drop-zone--over');

            if (!draggedCard || draggedCard.dataset.assigned === '0') return;

            const itemId = draggedCard.dataset.itemId;
            await unassignItem(itemId);
        });
    }

    async function assignItem(itemId, officerId) {
        clearError();
        setLoading(true);

        try {
            const body = new URLSearchParams({ assigned_to: officerId, _token: csrf });
            const res = await fetch(`/entry-queue/${itemId}/assign`, {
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
                throw new Error(data.message || 'Assignment failed.');
            }

            window.location.reload();
        } catch (err) {
            showError(err.message || 'Assignment failed.');
        } finally {
            setLoading(false);
        }
    }

    async function unassignItem(itemId) {
        clearError();
        setLoading(true);

        try {
            const body = new URLSearchParams({ _token: csrf });
            const res = await fetch(`/entry-queue/${itemId}/unassign`, {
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
                throw new Error(data.message || 'Unassign failed.');
            }

            window.location.reload();
        } catch (err) {
            showError(err.message || 'Unassign failed.');
        } finally {
            setLoading(false);
        }
    }

    function showError(message) {
        let alert = document.getElementById('distribute-board-error');
        if (!alert) {
            alert = document.createElement('div');
            alert.id = 'distribute-board-error';
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = '<span></span><button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            board.parentElement.insertBefore(alert, board);
        }
        alert.querySelector('span').textContent = message;
    }

    function setLoading(loading) {
        board.classList.toggle('pe-none', loading);
        board.classList.toggle('opacity-75', loading);
    }

    function clearError() {
        document.getElementById('distribute-board-error')?.remove();
    }
})();
