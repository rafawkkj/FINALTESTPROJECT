dark_mode.js
class DarkMode {
    constructor() {
        this.themeToggle = document.getElementById('themeToggle');
        this.themeIcon = this.themeToggle ? this.themeToggle.querySelector('.theme-icon') : null;
        this.currentTheme = localStorage.getItem('theme') || 'light';
        
        this.init();
    }

    init() {
        // Aplicar tema salvo
        this.applyTheme(this.currentTheme);

        // Adicionar evento de clique se o botão existir
        if (this.themeToggle) {
            this.themeToggle.addEventListener('click', () => {
                this.toggleTheme();
            });
        }

        // Atualizar ícone baseado no tema
        this.updateIcon();
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        this.currentTheme = theme;
        this.updateIcon();
        
        // Disparar evento personalizado para outros componentes
        window.dispatchEvent(new CustomEvent('themeChanged', { detail: theme }));
    }

    toggleTheme() {
        const newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        this.applyTheme(newTheme);
        
        // Adicionar animação suave
        document.documentElement.style.transition = 'all 0.3s ease';
        setTimeout(() => {
            document.documentElement.style.transition = '';
        }, 300);
    }

    updateIcon() {
        if (this.themeIcon) {
            if (this.currentTheme === 'dark') {
                this.themeIcon.textContent = '☀️';
                this.themeToggle.setAttribute('aria-label', 'Alternar para modo claro');
            } else {
                this.themeIcon.textContent = '🌙';
                this.themeToggle.setAttribute('aria-label', 'Alternar para modo escuro');
            }
        }
    }

    // Método para verificar o tema atual
    getCurrentTheme() {
        return this.currentTheme;
    }
}

// Inicializar dark mode quando DOM carregar
document.addEventListener('DOMContentLoaded', () => {
    window.darkMode = new DarkMode();
    
    // Debug: verificar se está funcionando
    console.log('Dark Mode inicializado. Tema atual:', window.darkMode.getCurrentTheme());
});