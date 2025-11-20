<?php
require_once 'config.php';
require_once 'database.php';

// Buscar notícias publicadas
$stmt = $pdo->prepare("
    SELECT n.*, u.nome as autor_nome 
    FROM noticias n 
    LEFT JOIN usuarios u ON n.autor_id = u.id 
    WHERE n.status = 'publicada' 
    ORDER BY n.data_publicacao DESC 
    LIMIT 6
");
$stmt->execute();
$noticias = $stmt->fetchAll();

// Contar estatísticas
$totalNoticias = $pdo->query("SELECT COUNT(*) FROM noticias WHERE status = 'publicada'")->fetchColumn();
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Notícias</title>
    
    <!-- CSS EMBUTIDO COM NOVO ESTILO -->
    <style>
        /* Reset e Base - Estilo Moderno */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }

        :root {
            --primary-color: #ff6ec7;
            --primary-light: #ffa8e2;
            --secondary-color: #6ecbff;
            --text-color: #5a3e85;
            --text-light: #8a6fb8;
            --bg-color: #fff7d6;
            --card-bg: #ffffff;
            --border-color: #e7d9ff;
            --shadow: 0 8px 30px rgba(0,0,0,0.08);
            --shadow-hover: 0 15px 40px rgba(0,0,0,0.12);
            --success-color: #6ee7a7;
            --warning-color: #ffe58a;
            --danger-color: #ff6b6b;
            --border-radius: 16px;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Dark Mode Variables */
        [data-theme="dark"] {
            --primary-color: #ff8cd9;
            --primary-light: #ffb5e8;
            --secondary-color: #9dd7ff;
            --text-color: #f3e7ff;
            --text-light: #c9b5ff;
            --bg-color: #0f0f1a;
            --card-bg: #1a1a2e;
            --border-color: #2d2b42;
            --shadow: 0 8px 30px rgba(0,0,0,0.3);
            --shadow-hover: 0 15px 40px rgba(0,0,0,0.4);
        }

        body {
            background: linear-gradient(135deg, var(--bg-color) 0%, #f8f4ff 100%);
            color: var(--text-color);
            line-height: 1.7;
            transition: var(--transition);
            min-height: 100vh;
        }

        [data-theme="dark"] body {
            background: linear-gradient(135deg, var(--bg-color) 0%, #1a1a2e 100%);
        }

        /* Layout */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Header - Estilo Glassmorphism */
        header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1.2rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        [data-theme="dark"] header {
            background: rgba(26, 26, 46, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo h2 {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Menu - Estilo Moderno */
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-link {
            color: var(--text-color);
            font-weight: 600;
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        /* Botão de tema - Estilo Flutuante */
        .theme-toggle {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .theme-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            opacity: 0;
            transition: opacity 0.3s;
            border-radius: 50%;
        }

        .theme-toggle:hover::before {
            opacity: 0.1;
        }

        .theme-toggle:hover {
            transform: rotate(15deg) scale(1.1);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Hero Section - Estilo Impactante */
        .hero {
            text-align: center;
            padding: 6rem 0 4rem;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, var(--primary-light) 0%, transparent 70%);
            opacity: 0.3;
            z-index: -1;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .hero-content p {
            color: var(--text-light);
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto 3rem;
            font-weight: 500;
        }

        /* Dashboard Layout */
        .dashboard {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2.5rem;
            padding: 2rem 0;
        }

        @media (max-width: 968px) {
            .dashboard {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        /* Card - Estilo Glassmorphism */
        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            z-index: -1;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .card h2 {
            color: var(--text-color);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .card h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        /* News Grid - Estilo Moderno */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .news-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            border: 1px solid var(--border-color);
        }

        .news-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .news-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .news-image {
            width: 100%;
            height: 220px;
            overflow: hidden;
            position: relative;
        }

        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .news-card:hover .news-image img {
            transform: scale(1.1);
        }

        .news-content {
            padding: 2rem;
        }

        .news-content h3 {
            font-size: 1.3rem;
            color: var(--text-color);
            margin-bottom: 1rem;
            line-height: 1.4;
            font-weight: 700;
        }

        .news-excerpt {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        /* Meta - Estilo Minimalista */
        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        /* Botão Ler mais - Estilo Moderno */
        .read-more {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .read-more::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .read-more:hover::before {
            left: 100%;
        }

        .read-more:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 110, 199, 0.3);
        }

        /* Stats - Estilo Destaque */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.2rem;
        }

        .stat-item {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1.5rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Weather - Estilo Glass */
        .weather-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .weather-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .weather-icon {
            font-size: 3rem;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
        }

        .weather-temp {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .weather-desc {
            color: var(--text-light);
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        /* Footer - Estilo Moderno */
        footer {
            margin-top: 6rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 4rem 0 2rem;
            color: white;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="1000,0 1000,100 0,100"/></svg>');
            background-size: cover;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            position: relative;
            z-index: 1;
        }

        .footer-section h3,
        .footer-section h4 {
            color: white;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .footer-section p {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: var(--transition);
            display: block;
            margin-bottom: 0.5rem;
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-bottom {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.8rem;
            }
            
            .hero-content p {
                font-size: 1.1rem;
            }
            
            .nav-menu {
                flex-direction: column;
                gap: 1rem;
            }
            
            .news-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .card {
                padding: 2rem;
            }
        }

        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .news-card, .card, .stat-item {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Utilitários */
        .text-center { text-align: center; }
        .no-news { 
            padding: 3rem; 
            color: var(--text-light);
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <a href="index.php" style="color: inherit; text-decoration: none;">
                        <h2>CampusAgora</h2>
                    </a>
                </div>
                <div class="nav-menu">
                    <a href="index.php" class="nav-link">Home</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php" class="nav-link">Dashboard</a>
                        <?php if (isAdmin()): ?>
                            <a href="gerenciar_noticias.php" class="nav-link">Gerenciar Notícias</a>
                        <?php endif; ?>
                        <a href="logout.php" class="nav-link">Sair</a>
                    <?php else: ?>
                        <a href="login.php" class="nav-link">Login</a>
                        <a href="cadastro.php" class="nav-link">Cadastrar</a>
                    <?php endif; ?>
                    
                    <!-- Botão Dark Mode -->
                    <button class="theme-toggle" id="themeToggle" aria-label="Alternar tema">
                        <span class="theme-icon">🌙</span>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>CampusAgora Notícias</h1>
                <p>Todas as novas notícias estudantis em um só lugar!</p>
            </div>
        </section>

        <!-- Dashboard -->
        <section class="dashboard">
            <div class="main-content">
                <div class="card">
                    <h2>Notícias em Destaque</h2>
                    <div class="news-grid">
                        <?php if ($noticias): ?>
                            <?php foreach ($noticias as $noticia): ?>
                                <article class="news-card">
                                    <?php if ($noticia['imagem'] && file_exists('uploads/' . $noticia['imagem'])): ?>
                                        <div class="news-image">
                                            <img src="uploads/<?= $noticia['imagem'] ?>" alt="<?= htmlspecialchars($noticia['titulo']) ?>">
                                        </div>
                                    <?php endif; ?>
                                    <div class="news-content">
                                        <h3><?= htmlspecialchars($noticia['titulo']) ?></h3>
                                        <p class="news-excerpt">
                                            <?= substr(strip_tags($noticia['conteudo']), 0, 150) ?>...
                                        </p>
                                        <div class="news-meta">
                                            <span class="news-author">Por <?= $noticia['autor_nome'] ?></span>
                                            <span class="news-date">
                                                <?= date('d/m/Y', strtotime($noticia['data_publicacao'])) ?>
                                            </span>
                                        </div>
                                        <a href="noticia.php?id=<?= $noticia['id'] ?>" class="read-more">
                                            Ler mais →
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-news">
                                <p>Nenhuma notícia publicada ainda.</p>
                                <?php if (isAdmin()): ?>
                                    <a href="cadastrar_noticias.php" class="read-more" style="margin-top: 1.5rem; display: inline-block;">
                                        Criar Primeira Notícia
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <aside class="sidebar">
                <!-- Estatísticas -->
                <div class="card">
                    <h2>Estatísticas</h2>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number"><?= $totalNoticias ?></div>
                            <div class="stat-label">Notícias Publicadas</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?= $totalUsuarios ?></div>
                            <div class="stat-label">Usuários Cadastrados</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">24h</div>
                            <div class="stat-label">Cobertura</div>
                        </div>
                    </div>
                </div>

                <!-- Clima -->
                <div class="card">
                    <h2>Clima Agora</h2>
                    <div class="weather-card" id="currentWeather">
                        <div class="weather-info">
                            <div class="weather-icon" id="weatherIcon">🌤️</div>
                            <div class="weather-details">
                                <div class="weather-temp" id="weatherTemp">--°C</div>
                                <div class="weather-desc" id="weatherDesc">Carregando...</div>
                                <div class="weather-location" id="weatherLocation">Sua localização</div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>CampusAgora</h3>
                    <p>Sua fonte confiável de informações atualizadas</p>
                </div>
                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <a href="index.php">Home</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php">Dashboard</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 CampusAgora. Desenvolvido por <strong>Rafael B. Moog</strong></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript do Dark Mode -->
    <script>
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

                // Adicionar evento de clique
                if (this.themeToggle) {
                    this.themeToggle.addEventListener('click', () => {
                        this.toggleTheme();
                    });
                }
            }

            applyTheme(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem('theme', theme);
                this.currentTheme = theme;
                this.updateIcon();
            }

            toggleTheme() {
                const newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
                this.applyTheme(newTheme);
            }

            updateIcon() {
                if (this.themeIcon) {
                    if (this.currentTheme === 'dark') {
                        this.themeIcon.textContent = '☀️';
                    } else {
                        this.themeIcon.textContent = '🌙';
                    }
                }
            }
        }

        // Inicializar quando a página carregar
        document.addEventListener('DOMContentLoaded', () => {
            new DarkMode();
        });
    </script>

    <script src="js/weather.js"></script>
</body>
</html>