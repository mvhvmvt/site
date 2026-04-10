/**
 * DakarExplore — JavaScript principal
 * Recherche dynamique, favoris, animations, étoiles interactives
 */

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initSearch();
    initFavorites();
    initStarRating();
    initScrollAnimations();
    initFormValidation();
});

// ============================================
// Menu mobile
// ============================================
function initMobileMenu() {
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');

    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        menu.classList.toggle('active');
        toggle.textContent = menu.classList.contains('active') ? '✕' : '☰';
    });

    // Fermer le menu en cliquant à l'extérieur
    document.addEventListener('click', (e) => {
        if (!toggle.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove('active');
            toggle.textContent = '☰';
        }
    });
}

// ============================================
// Recherche dynamique AJAX
// ============================================
function initSearch() {
    const input = document.getElementById('searchInput');
    const dropdown = document.getElementById('searchDropdown');

    if (!input || !dropdown) return;

    let debounceTimer;

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        const query = input.value.trim();

        if (query.length < 2) {
            dropdown.classList.remove('active');
            dropdown.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/api/recherche.php?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    renderSearchResults(data.results, dropdown);
                })
                .catch(err => {
                    console.error('Erreur de recherche:', err);
                });
        }, 300);
    });

    // Fermer le dropdown en cliquant à l'extérieur
    document.addEventListener('click', (e) => {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.remove('active');
        }
    });

    // Focus sur l'input réouvre le dropdown
    input.addEventListener('focus', () => {
        if (dropdown.innerHTML.trim()) {
            dropdown.classList.add('active');
        }
    });
}

function renderSearchResults(results, dropdown) {
    if (!results || Object.keys(results).length === 0) {
        dropdown.innerHTML = '<div style="padding:16px;text-align:center;color:#6b7280;font-size:0.9rem;">Aucun résultat trouvé</div>';
        dropdown.classList.add('active');
        return;
    }

    const categoryLabels = {
        appartements: '🏠 Appartements',
        restaurants: '🍽️ Restaurants',
        activites: '🎯 Activités'
    };

    let html = '';

    for (const [category, items] of Object.entries(results)) {
        html += `<div class="search-result-category">${categoryLabels[category] || category}</div>`;
        for (const item of items) {
            html += `
                <a href="${item.url}" class="search-result-item">
                    <img src="${item.image}" alt="${item.nom}" loading="lazy">
                    <div class="result-info">
                        <h4>${escapeHtml(item.nom)}</h4>
                        <p>${escapeHtml(item.subtitle)}</p>
                    </div>
                </a>
            `;
        }
    }

    dropdown.innerHTML = html;
    dropdown.classList.add('active');
}

// ============================================
// Système de favoris (AJAX)
// ============================================
function initFavorites() {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-favorite');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        const type = btn.dataset.type;
        const id = btn.dataset.id;

        if (!type || !id) return;

        fetch('/favoris/traitement_favoris.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type, element_id: parseInt(id) })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const heart = btn.querySelector('.heart');
                    if (data.action === 'added') {
                        btn.classList.add('active');
                        heart.textContent = '♥';
                        showToast('Ajouté aux favoris ♥');
                    } else {
                        btn.classList.remove('active');
                        heart.textContent = '♡';
                        showToast('Retiré des favoris');
                    }
                    // Petit animation
                    btn.style.transform = 'scale(1.3)';
                    setTimeout(() => btn.style.transform = '', 300);
                } else {
                    if (data.message === 'Non connecté') {
                        window.location.href = '/auth/connexion.php';
                    }
                }
            })
            .catch(err => console.error('Erreur favori:', err));
    });
}

// ============================================
// Notation par étoiles interactive
// ============================================
function initStarRating() {
    const starContainers = document.querySelectorAll('.star-rating-input');

    starContainers.forEach(container => {
        const stars = container.querySelectorAll('.star');
        const noteInput = container.parentElement.querySelector('#noteInput') ||
            container.closest('form')?.querySelector('input[name="note"]');

        if (!noteInput) return;

        // Initialiser à 5 étoiles
        highlightStars(stars, 5);

        stars.forEach(star => {
            star.addEventListener('mouseenter', () => {
                highlightStars(stars, parseInt(star.dataset.value));
            });

            star.addEventListener('click', () => {
                const value = parseInt(star.dataset.value);
                noteInput.value = value;
                highlightStars(stars, value);
                // Marquer comme sélectionnées
                stars.forEach(s => {
                    s.classList.toggle('selected', parseInt(s.dataset.value) <= value);
                });
            });
        });

        container.addEventListener('mouseleave', () => {
            const currentValue = parseInt(noteInput.value) || 5;
            highlightStars(stars, currentValue);
        });
    });
}

function highlightStars(stars, value) {
    stars.forEach(star => {
        const starValue = parseInt(star.dataset.value);
        star.style.color = starValue <= value ? '#FECF00' : '#d1d5db';
        star.style.transform = starValue <= value ? 'scale(1.1)' : 'scale(1)';
    });
}

// ============================================
// Animations au défilement
// ============================================
function initScrollAnimations() {
    const elements = document.querySelectorAll('.animate-on-scroll');

    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    elements.forEach(el => observer.observe(el));
}

// ============================================
// Validation des formulaires
// ============================================
function initFormValidation() {
    // Validation inscription
    const inscriptionForm = document.getElementById('inscriptionForm');
    if (inscriptionForm) {
        inscriptionForm.addEventListener('submit', (e) => {
            const password = inscriptionForm.querySelector('#mot_de_passe').value;
            const confirm = inscriptionForm.querySelector('#mot_de_passe_confirm').value;

            if (password !== confirm) {
                e.preventDefault();
                showToast('Les mots de passe ne correspondent pas', 'error');
                return;
            }

            if (password.length < 6) {
                e.preventDefault();
                showToast('Le mot de passe doit contenir au moins 6 caractères', 'error');
                return;
            }
        });
    }
}

// ============================================
// Utilitaires
// ============================================

// Toast notification
function showToast(message, type = 'success') {
    // Supprimer le toast existant
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        padding: 14px 24px;
        background: ${type === 'error' ? '#ef4444' : '#00853F'};
        color: white;
        border-radius: 12px;
        font-weight: 500;
        font-size: 0.95rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        z-index: 10000;
        animation: slideUp 0.3s ease;
        font-family: 'Inter', sans-serif;
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Échapper le HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Animation CSS pour les toasts
const toastStyle = document.createElement('style');
toastStyle.textContent = `
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(toastStyle);
