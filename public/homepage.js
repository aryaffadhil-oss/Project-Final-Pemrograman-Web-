document.querySelectorAll('.btn-primary, .btn-light').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.getElementById('daftar');

        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});


window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');

    if (window.scrollY > 50) {
        navbar.style.boxShadow = "0 4px 20px rgba(0,0,0,0.1)";
        navbar.style.backdropFilter = "blur(10px)";
    } else {
        navbar.style.boxShadow = "none";
        navbar.style.backdropFilter = "blur(0)";
    }
});


const cards = document.querySelectorAll('.card, .unggul-card, .stat-item');

function revealOnScroll() {

    cards.forEach(card => {

        const posisi = card.getBoundingClientRect().top;
        const layar = window.innerHeight - 100;

        if (posisi < layar) {
            card.classList.add('show');
        }

    });

}

window.addEventListener('scroll', revealOnScroll);

revealOnScroll();


document.querySelectorAll('button, .btn').forEach(btn => {

    btn.addEventListener('click', () => {

        btn.classList.add('clicked');

        setTimeout(() => {
            btn.classList.remove('clicked');
        }, 200);

    });

});

function toggleFasilitas() {

    const detail = document.getElementById('detailFasilitas');

    detail.classList.toggle('show');

}

// ========== MODERN CARD INTERACTION ==========

document.querySelectorAll('.modern-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        // Add glow effect
        this.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
    });
    
    // Click to expand content
    card.addEventListener('click', function() {
        const content = this.querySelector('.card-content');
        this.classList.toggle('expanded');
    });
});

// Stagger animation for cards on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            entry.target.style.animation = `fadeIn 0.6s ease ${index * 0.1}s forwards`;
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.querySelectorAll('.modern-card').forEach(card => {
    card.style.opacity = '0';
    observer.observe(card);
});

// ========== JALUR PENDAFTARAN CARD INTERACTION ==========

document.querySelectorAll('.jalur-card').forEach((card, index) => {
    card.addEventListener('mouseenter', function() {
        this.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
    });
});

const jalurObserverOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const jalurObserver = new IntersectionObserver(function(entries) {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            entry.target.style.animation = `slideInUp 0.6s ease ${index * 0.15}s forwards`;
            jalurObserver.unobserve(entry.target);
        }
    });
}, jalurObserverOptions);

document.querySelectorAll('.jalur-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    jalurObserver.observe(card);
});

document.querySelectorAll('.jalur-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.position = 'absolute';
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.style.background = 'rgba(255, 255, 255, 0.5)';
        ripple.style.borderRadius = '50%';
        ripple.style.transform = 'scale(0)';
        ripple.style.animation = 'ripple 0.6s ease-out';
        ripple.style.pointerEvents = 'none';
        
        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    });
});

// ========== STATS COUNTER ANIMATION ==========

const animatedNumbers = {};

function animateCounter(element, target, duration = 2000) {
    if (animatedNumbers[element]) return; // Prevent multiple animations
    
    animatedNumbers[element] = true;
    
    let current = 0;
    const increment = target / (duration / 16); // 16ms per frame (60fps)
    const startTime = Date.now();
    
    const updateCounter = () => {
        const elapsed = Date.now() - startTime;
        current = Math.min(Math.floor((elapsed / duration) * target), target);
        element.textContent = current + '+';
        
        if (current < target) {
            requestAnimationFrame(updateCounter);
        }
    };
    
    updateCounter();
}

const statObserverOptions = {
    threshold: 0.2,
    rootMargin: '0px 0px -50px 0px'
};

const statObserver = new IntersectionObserver(function(entries) {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            const statCard = entry.target.querySelector('.stat-card');
            const statNumber = statCard.querySelector('.stat-number');
            const target = parseInt(statCard.getAttribute('data-target'));
            
            // Add entrance animation
            statCard.style.animation = `slideInUp 0.6s ease ${index * 0.15}s forwards`;
            
            // Start counter animation after entrance
            setTimeout(() => {
                animateCounter(statNumber, target, 2000);
            }, (index * 150) + 300);
            
            statObserver.unobserve(entry.target);
        }
    });
}, statObserverOptions);

document.querySelectorAll('.stat-item').forEach((item, index) => {
    const target = item.getAttribute('data-stat-number');
    const statCard = item.querySelector('.stat-card');
    statCard.setAttribute('data-target', target);
    
    item.style.opacity = '0';
    item.style.transform = 'translateY(20px)';
    statObserver.observe(item);
});

// ========== FUNGSI TOMBOL HOME KE ATAS ==========
const btnHome = document.getElementById('btnHome');

if (btnHome) {
    btnHome.addEventListener('click', function(e) {
        e.preventDefault(); // Mencegah URL menambahkan tanda "#" di akhir
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// ========== INTERUPSI TOMBOL DAFTAR JALUR (HANYA AKTIF JIKA BELUM LOGIN) ==========
document.querySelectorAll('.jalur-btn.wajib-login').forEach(btn => {
    btn.addEventListener('click', function(e) {
        // 1. Mencegah lompatan langsung link jika user belum login
        e.preventDefault();

        // 2. Mencari area CTA yang memiliki ID 'daftar'
        const areaLogin = document.getElementById('daftar');
        
        if (areaLogin) {
            // 3. Menggulir layar ke area Login secara smooth
            areaLogin.scrollIntoView({ behavior: 'smooth' });

            // 4. Memunculkan pop-up alert setelah jeda waktu agar animasi scroll jalan duluan
            setTimeout(() => {
                alert("Login terlebih dahulu untuk melakukan sesi pendaftaran!");
            }, 600);
        }
    });
});
