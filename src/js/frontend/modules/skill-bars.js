export function init() {
    const cards = document.querySelectorAll('.mew-sk-card');
    if (!cards.length) return;

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('is-visible'));
        return;
    }

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2, rootMargin: '0px 0px -10% 0px' });

    cards.forEach((c) => io.observe(c));
}
