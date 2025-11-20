<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header>
    <div class="container">
        <nav class="navbar">
            <div class="nav-brand">
                <a href="index.php" class="logo">
                    <h2>CampusAgora</h2>
                </a>
            </div>
            
            <div class="nav-menu" id="navMenu">
                <a href="index.php" class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a>
                
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
                    
                    <?php if (isAdmin()): ?>
                        <a href="gerenciar_noticias.php" class="nav-link <?= $currentPage == 'gerenciar_noticias.php' ? 'active' : '' ?>">Gerenciar Notícias</a>
                        <a href="gerenciar_usuarios.php" class="nav-link <?= $currentPage == 'gerenciar_usuarios.php' ? 'active' : '' ?>">Usuários</a>
                    <?php endif; ?>
                    
                    <div class="user-menu">
                        <span class="user-name">Olá, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <div class="user-dropdown">
                            <a href="mudar_senha.php" class="dropdown-item">Mudar Senha</a>
                            <a href="logout.php" class="dropdown-item logout">Sair</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="nav-link <?= $currentPage == 'login.php' ? 'active' : '' ?>">Login</a>
                    <a href="cadastro.php" class="nav-link <?= $currentPage == 'cadastro.php' ? 'active' : '' ?>">Cadastrar</a>
                <?php endif; ?>
                
                <!-- Botão Dark Mode Corrigido -->
                <button class="theme-toggle" id="themeToggle" aria-label="Alternar tema">
                    <span class="theme-icon">🌙</span>
                </button>
                
                <button class="nav-toggle" id="navToggle" aria-label="Menu mobile">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>
    </div>
</header>

<!-- CSS CORRETO PARA HEADER -->
<style>
    /* HEADER CORRIGIDO */
    header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 1rem 0;
        box-shadow: var(--shadow);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .nav-brand .logo {
        color: white;
        text-decoration: none;
    }

    .nav-brand h2 {
        font-size: 1.8rem;
        font-weight: 800;
        text-shadow: 0 2px 6px rgba(0,0,0,0.08);
        word-break: break-word;
        line-height: 1.2;
    }

    .nav-menu {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        flex-wrap: wrap;
    }

    .nav-link {
        color: white;
        text-decoration: none;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 8px;
        background: rgba(255,255,255,0.12);
        transition: var(--transition);
        white-space: nowrap;
        text-align: center;
        word-break: keep-all;
    }

    .nav-link:hover,
    .nav-link.active {
        background: rgba(255,255,255,0.25);
        transform: translateY(-1px);
    }

    /* USER MENU CORRIGIDO */
    .user-menu {
        position: relative;
        display: inline-block;
    }

    .user-name {
        color: white;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 8px;
        background: rgba(255,255,255,0.12);
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
        display: inline-block;
    }

    .user-name:hover {
        background: rgba(255,255,255,0.25);
    }

    .user-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border-radius: 8px;
        box-shadow: var(--shadow-hover);
        min-width: 180px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1001;
    }

    .user-menu:hover .user-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown-item {
        display: block;
        padding: 0.8rem 1rem;
        color: var(--text-color);
        text-decoration: none;
        border-bottom: 1px solid var(--border-color);
        transition: var(--transition);
        word-break: break-word;
        line-height: 1.3;
    }

    .dropdown-item:hover {
        background: var(--primary-light);
        color: white;
    }

    .dropdown-item.logout {
        color: #dc3545;
        border-bottom: none;
        border-radius: 0 0 8px 8px;
    }

    .dropdown-item.logout:hover {
        background: #dc3545;
        color: white;
    }

    /* BOTÕES CORRIGIDOS */
    .theme-toggle {
        background: rgba(255,255,255,0.2);
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .theme-toggle:hover {
        background: rgba(255,255,255,0.35);
        transform: rotate(15deg) scale(1.05);
    }

    .nav-toggle {
        display: none;
        background: rgba(255,255,255,0.2);
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 8px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        transition: var(--transition);
    }

    .nav-toggle span {
        width: 20px;
        height: 2px;
        background: white;
        transition: var(--transition);
    }

    .nav-toggle:hover {
        background: rgba(255,255,255,0.35);
    }

    /* DARK MODE PARA HEADER */
    [data-theme="dark"] .user-dropdown {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
    }

    [data-theme="dark"] .dropdown-item {
        color: var(--text-color);
        border-bottom-color: var(--border-color);
    }

    [data-theme="dark"] .dropdown-item:hover {
        background: var(--primary-color);
        color: white;
    }

    /* RESPONSIVIDADE CORRIGIDA */
    @media (max-width: 1024px) {
        .nav-menu {
            gap: 0.6rem;
        }
        
        .nav-link {
            padding: 0.5rem 0.8rem;
            font-size: 0.9rem;
        }
        
        .user-name {
            padding: 0.5rem 0.8rem;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 768px) {
        .navbar {
            flex-wrap: nowrap;
        }
        
        .nav-brand h2 {
            font-size: 1.5rem;
        }
        
        .nav-menu {
            position: fixed;
            top: 70px;
            left: 0;
            width: 100%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            flex-direction: column;
            padding: 1rem;
            box-shadow: var(--shadow-hover);
            transform: translateY(-100%);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }
        
        .nav-menu.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }
        
        .nav-link {
            width: 100%;
            text-align: center;
            padding: 0.8rem 1rem;
            border-radius: 6px;
            margin-bottom: 0.5rem;
        }
        
        .user-menu {
            width: 100%;
            text-align: center;
        }
        
        .user-name {
            width: 100%;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .user-dropdown {
            position: static;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            background: rgba(255,255,255,0.1);
            margin-top: 0.5rem;
        }
        
        .dropdown-item {
            color: white;
            border-bottom-color: rgba(255,255,255,0.2);
        }
        
        .dropdown-item:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .dropdown-item.logout {
            color: #ff6b6b;
        }
        
        .dropdown-item.logout:hover {
            background: #ff6b6b;
            color: white;
        }
        
        .theme-toggle {
            order: -1;
            margin-bottom: 0.5rem;
        }
        
        .nav-toggle {
            display: flex;
        }
        
        .nav-menu.active ~ .nav-toggle span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }
        
        .nav-menu.active ~ .nav-toggle span:nth-child(2) {
            opacity: 0;
        }
        
        .nav-menu.active ~ .nav-toggle span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }
    }

    @media (max-width: 480px) {
        .nav-brand h2 {
            font-size: 1.3rem;
        }
        
        header {
            padding: 0.8rem 0;
        }
        
        .nav-menu {
            top: 60px;
        }
    }

    /* CORREÇÃO PARA TEXTO LONGO NO NOME DO USUÁRIO */
    .user-name {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .user-name {
            max-width: none;
        }
    }
</style>

<!-- JAVASCRIPT PARA MENU MOBILE -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
            });
            
            // Fechar menu ao clicar em um link
            const navLinks = navMenu.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    navMenu.classList.remove('active');
                });
            });
            
            // Fechar menu ao redimensionar a tela
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) {
                    navMenu.classList.remove('active');
                }
            });
        }
    });
</script>