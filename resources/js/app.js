document.addEventListener('DOMContentLoaded', function () {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideInLeft {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }
        @keyframes pulseSoft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .stagger-item {
            opacity: 0;
            animation: fadeInUp 0.4s ease-out forwards;
        }
    `;
    document.head.appendChild(style);

    document.querySelectorAll('button, a[href], input[type="submit"]').forEach(el => {
        el.addEventListener('mousedown', () => el.classList.add('active'));
        el.addEventListener('mouseup', () => el.classList.remove('active'));
    });

    const cards = document.querySelectorAll('.stat-card, .bg-white.rounded-xl');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.4s ease-out forwards';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        cards.forEach(card => observer.observe(card));
    }
});
