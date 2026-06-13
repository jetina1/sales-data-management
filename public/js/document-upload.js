(() => {
    document.querySelectorAll('[data-doc-upload]').forEach((wrap) => {
        const target = wrap.querySelector('[data-doc-input]');
        const filenameEl = wrap.querySelector('[data-doc-filename]');
        const accept = wrap.dataset.accept || 'image/*';

        wrap.querySelector('[data-doc-camera]')?.addEventListener('click', () => {
            openPicker({ accept, capture: 'environment', target, filenameEl });
        });

        wrap.querySelector('[data-doc-gallery]')?.addEventListener('click', () => {
            openPicker({ accept, capture: null, target, filenameEl });
        });

        target?.addEventListener('change', () => {
            updateFilename(target, filenameEl);
        });
    });

    function openPicker({ accept, capture, target, filenameEl }) {
        const picker = document.createElement('input');
        picker.type = 'file';
        picker.accept = accept;
        if (capture) {
            picker.capture = capture;
        }

        picker.addEventListener('change', () => {
            const file = picker.files?.[0];
            if (!file || !target) {
                return;
            }

            const dt = new DataTransfer();
            dt.items.add(file);
            target.files = dt.files;
            target.dispatchEvent(new Event('change', { bubbles: true }));
            updateFilename(target, filenameEl);
        });

        picker.click();
    }

    function updateFilename(input, el) {
        if (!el) {
            return;
        }

        const file = input.files?.[0];
        el.textContent = file ? `Selected: ${file.name}` : 'No file chosen';
        el.classList.toggle('text-success', !!file);
        el.classList.toggle('text-muted', !file);
    }
})();
