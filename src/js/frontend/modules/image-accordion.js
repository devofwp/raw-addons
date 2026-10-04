export function init() {
    document.querySelectorAll('.rawadd-ia[data-trigger="click"]').forEach((root) => {
        const items = root.querySelectorAll('.rawadd-ia-item');
        if (!items.length) return;

        items.forEach((item) => {
            item.addEventListener('click', () => {
                items.forEach((i) => i.classList.remove('is-active'));
                item.classList.add('is-active');
            });
            item.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    items.forEach((i) => i.classList.remove('is-active'));
                    item.classList.add('is-active');
                }
            });
        });
    });
}
