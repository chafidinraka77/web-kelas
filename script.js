window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) {
        // Hilangkan loading dalam 0.5 detik setelah web siap
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => { loader.style.display = 'none'; }, 500);
        }, 500);
    }
});

// Failsafe: Jika loading nyangkut lebih dari 3 detik, paksa hilang
setTimeout(() => {
    const loader = document.getElementById('loader');
    if (loader) loader.style.display = 'none';
}, 3000);