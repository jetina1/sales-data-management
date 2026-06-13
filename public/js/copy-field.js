(function () {
    document.querySelectorAll('.copy-field-btn').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const input = document.getElementById(btn.dataset.copyTarget);
            if (!input || input.value === '—') return;

            const text = input.value;

            try {
                await navigator.clipboard.writeText(text);
            } catch {
                input.select();
                document.execCommand('copy');
            }

            const icon = btn.querySelector('i');
            const prevClass = icon?.className;
            if (icon) {
                icon.className = 'bi bi-check2 text-success';
            }
            btn.classList.add('border-success');

            setTimeout(() => {
                if (icon && prevClass) icon.className = prevClass;
                btn.classList.remove('border-success');
            }, 1200);
        });
    });

    document.querySelectorAll('[data-copy-all]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const root = document.querySelector(btn.dataset.copyAll);
            if (!root) return;

            const lines = [];
            root.querySelectorAll('.copy-field').forEach((field) => {
                const label = field.querySelector('.form-label')?.textContent?.trim();
                const value = field.querySelector('.copy-field-input')?.value?.trim();
                if (label && value && value !== '—') {
                    lines.push(`${label}: ${value}`);
                }
            });

            if (!lines.length) return;

            const text = lines.join('\n');

            try {
                await navigator.clipboard.writeText(text);
            } catch {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }

            const original = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Copied all';
            setTimeout(() => { btn.innerHTML = original; }, 1500);
        });
    });
})();
