const root = document.documentElement;

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
});

const mobileToggle = document.querySelector('[data-mobile-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

if (mobileToggle && mobileMenu) {
    mobileToggle.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
}

const likeForm = document.getElementById('like-form');

if (likeForm) {
    const button = document.getElementById('like-button');
    const label = document.getElementById('like-label');
    const count = document.getElementById('like-count');
    const activeClasses = ['bg-gradient-to-r', 'from-rose-500', 'to-pink-500', 'text-white', 'shadow-lg', 'shadow-rose-500/30'];
    const inactiveClasses = ['bg-white/80', 'text-slate-700', 'hover:bg-rose-50', 'hover:text-rose-600', 'dark:bg-slate-800/80', 'dark:text-slate-200', 'dark:hover:bg-rose-950/60'];

    likeForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const response = await fetch(likeForm.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        });

        if (!response.ok) {
            return;
        }

        const data = await response.json();
        const liked = Boolean(data.liked);

        count.textContent = data.likes_count;
        button.dataset.liked = liked ? '1' : '0';
        label.textContent = liked ? button.dataset.likedLabel : button.dataset.likeLabel;
        activeClasses.forEach((className) => button.classList.toggle(className, liked));
        inactiveClasses.forEach((className) => button.classList.toggle(className, !liked));
    });
}
