/* script.js - PT Nusantara Sawit Lestari
   Logika Interaktif Global (Scroll Reveal & Nav Highlight)
*/

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. SCROLL REVEAL ANIMATION
    const reveals = document.querySelectorAll('.reveal');
    const observerOptions = {
        threshold: 0.1
    };

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                // Memberikan delay sedikit antar elemen agar muncul bergantian
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, index * 80);
                revealObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    reveals.forEach(el => revealObserver.observe(el));


    // 2. BACK TO TOP BUTTON
    const backTopBtn = document.getElementById('back-top');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
            backTopBtn.classList.add('show');
        } else {
            backTopBtn.classList.remove('show');
        }
    });

    // Fungsi scroll ke atas saat tombol diklik
    if (backTopBtn) {
        backTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }


    // 3. AUTO-ACTIVE NAVBAR LINK
    // Logika ini otomatis mendeteksi halaman mana yang sedang dibuka
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const lingkunganPages = ['denah_full.php', 'keselamatan.php', 'apd.php'];

    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });

    // Aktifkan parent dropdown jika sedang di halaman Lingkungan Kerja
    if (lingkunganPages.includes(currentPage)) {
        const dropdownToggle = document.querySelector('.nav-link.dropdown-toggle');
        if (dropdownToggle) dropdownToggle.classList.add('active');
    }
});