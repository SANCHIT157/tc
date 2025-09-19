const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
const savedMode = localStorage.getItem('mode');
const isDark = savedMode === 'dark' || (savedMode === null && prefersDark);

if (isDark) document.body.classList.add('dark');

function toggleMode() {
    const dark = document.body.classList.toggle('dark');
    localStorage.setItem('mode', dark ? 'dark' : 'light');
    document.querySelector('.mode-toggle').textContent = dark ? '☀️' : '🌙';
}

// Update icon on load
window.addEventListener('DOMContentLoaded', () => {
    document.querySelector('.mode-toggle').textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
});