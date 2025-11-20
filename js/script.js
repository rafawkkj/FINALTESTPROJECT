// Main JavaScript file - Funcionalidades gerais
class PortalNoticias {
    constructor() {
        this.navToggle = document.getElementById('navToggle');
        this.navMenu = document.getElementById('navMenu');

        // --- DARK MODE ---
        this.themeToggleBtn = document.getElementById('themeToggle');
        this.themeIcon = this.themeToggleBtn ? this.themeToggleBtn.querySelector('.theme-icon') : null;

        this.init();
    }

    init() {
        this.initTheme();          // ⭐ DARK MODE funcionando em todas as páginas
        this.initMobileMenu();
        this.initAnimations();
        this.initNotifications();
        this.initForms();
    }

    // ==========================
    //        DARK MODE
    // ==========================
    initTheme() {
        const savedTheme = localStorage.getItem('theme') || 'light';

        // Aplica o tema salvo
        document.documentElement.setAttribute('data-theme', savedTheme);

        // Atualiza ícone, caso exista
        if (this.themeIcon) {
            this.themeIcon.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
        }

        // Se botão não existe na página, para por aqui
        if (!this.themeToggleBtn) return;

        // Alternar tema ao clicar
        this.themeToggleBtn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);

            if (this.themeIcon) {
                this.themeIcon.textContent = next === 'dark' ? '☀️' : '🌙';
            }
        });
    }

    // ==========================
    //     MENU MOBILE
    // ==========================
    initMobileMenu() {
        if (this.navToggle && this.navMenu) {
            this.navToggle.addEventListener('click', () => {
                this.navMenu.classList.toggle('active');
                this.navToggle.classList.toggle('active');
            });

            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    this.navMenu.classList.remove('active');
                    this.navToggle.classList.remove('active');
                });
            });
        }
    }

    // ==========================
    //      ANIMAÇÕES
    // ==========================
    initAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card, .news-card').forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(20px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(element);
        });
    }

    // ==========================
    //     NOTIFICAÇÕES
    // ==========================
    initNotifications() {
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    }

    // ==========================
    //       FORMULÁRIOS
    // ==========================
    initForms() {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', (e) => {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        this.showFieldError(field, 'Este campo é obrigatório');
                    } else {
                        this.clearFieldError(field);
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    this.showNotification('Por favor, preencha todos os campos obrigatórios', 'error');
                }
            });
        });

        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('input', () => {
                this.clearFieldError(input);
            });
        });
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        field.style.borderColor = '#dc3545';

        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = '#dc3545';
        errorDiv.style.fontSize = '0.8rem';
        errorDiv.style.marginTop = '0.3rem';
        errorDiv.textContent = message;

        field.parentNode.appendChild(errorDiv);
    }

    clearFieldError(field) {
        field.style.borderColor = '';
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type}`;
        notification.textContent = message;
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '10000';
        notification.style.minWidth = '300px';

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 500);
        }, 5000);
    }

    confirmAction(message) {
        return confirm(message);
    }
}

// Inicializar quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    window.portalNoticias = new PortalNoticias();
});

// Funções utilitárias globais
function formatDate(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString('pt-BR', options);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
