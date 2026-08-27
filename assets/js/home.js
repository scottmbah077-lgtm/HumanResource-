// assets/js/home.js - Home Page Specific JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== ANIMATE STATS NUMBERS =====
    animateStats();
    
    // ===== SCROLL ANIMATIONS =====
    observeElements();
});

// ===== ANIMATE STATS =====
function animateStats() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    if (statNumbers.length === 0) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const count = parseInt(target.getAttribute('data-count')) || 0;
                
                if (count > 0) {
                    animateNumber(target, count);
                } else {
                    target.textContent = '0';
                }
                
                observer.unobserve(target);
            }
        });
    }, {
        threshold: 0.5
    });
    
    statNumbers.forEach(num => observer.observe(num));
}

// ===== ANIMATE A SINGLE NUMBER =====
function animateNumber(element, target) {
    let current = 0;
    const duration = 1500;
    const steps = 60;
    const stepTime = duration / steps;
    const increment = Math.ceil(target / steps);
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = current.toLocaleString();
    }, stepTime);
}

// ===== SCROLL ANIMATIONS FOR FEATURE CARDS =====
function observeElements() {
    const cards = document.querySelectorAll('.feature-card');
    
    if (cards.length === 0) return;
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 150);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });
    
    cards.forEach(card => observer.observe(card));
}