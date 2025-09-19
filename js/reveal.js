// Fade-in on scroll — tiny helper
const reveals = document.querySelectorAll('.reveal');
const onScroll = () => {
    reveals.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if (top < window.innerHeight * 0.85) el.classList.add('active');
    });
};
document.addEventListener('scroll', onScroll);
window.addEventListener('load', onScroll);