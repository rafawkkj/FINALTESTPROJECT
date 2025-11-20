<?php
require_once 'config.php';
require_once 'database.php';

// Verificar se usuário está logado e é admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: login.php');
    exit;
}

// Processar ações (editar/excluir)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    
    try {
        if ($action === 'delete') {
            // Buscar notícia para excluir imagem
            $stmt = $pdo->prepare("SELECT imagem FROM noticias WHERE id = ?");
            $stmt->execute([$id]);
            $noticia = $stmt->fetch();
            
            // Excluir notícia
            $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ?");
            $stmt->execute([$id]);
            
            // Excluir imagem se existir
            if ($noticia && $noticia['imagem'] && file_exists(UPLOAD_DIR . $noticia['imagem'])) {
                unlink(UPLOAD_DIR . $noticia['imagem']);
            }
            
            $_SESSION['success'] = 'Notícia excluída com sucesso!';
        } elseif ($action === 'toggle_status') {
            // Alternar status
            $stmt = $pdo->prepare("UPDATE noticias SET status = IF(status = 'publicada', 'rascunho', 'publicada') WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['success'] = 'Status da notícia atualizado!';
        }
        
        header('Location: gerenciar_noticias.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Erro ao processar ação.';
    }
}

// Buscar todas as notícias
$stmt = $pdo->prepare("
    SELECT n.*, u.nome as autor_nome 
    FROM noticias n 
    LEFT JOIN usuarios u ON n.autor_id = u.id 
    ORDER BY n.data_publicacao DESC
");
$stmt->execute();
$noticias = $stmt->fetchAll();

// Mensagens de sucesso
$success = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Notícias - Portal de Notícias</title>
    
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

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 3rem 0;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.1;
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

        /* Alert Messages */
        .alert {
            padding: 1.2rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(110, 231, 167, 0.2), rgba(76, 217, 100, 0.1));
            color: #155724;
            border-color: rgba(110, 231, 167, 0.3);
        }

        /* Botões - Estilo Moderno */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 110, 199, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #4cd964);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(110, 231, 167, 0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color), #ffd93d);
            color: #5a3e85;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 229, 138, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #ff6b6b);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        }

        .btn-sm {
            padding: 0.6rem 1.2rem;
            font-size: 0.85rem;
        }

        /* Table - Estilo Moderno */
        .table-container {
            overflow-x: auto;
            border-radius: 16px;
            margin-bottom: 2rem;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .data-table th {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-weight: 600;
            padding: 1.5rem 1.2rem;
            text-align: left;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: sticky;
            top: 0;
        }

        .data-table td {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            vertical-align: top;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Status Badges */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-publicada {
            background: linear-gradient(135deg, var(--success-color), #4cd964);
            color: white;
        }

        .status-rascunho {
            background: linear-gradient(135deg, var(--warning-color), #ffd93d);
            color: #5a3e85;
        }

        /* News Content Styles */
        .news-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            line-height: 1.4;
        }

        .news-image-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.8rem;
            color: var(--text-light);
            background: rgba(255, 255, 255, 0.1);
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
        }

        .empty-state p {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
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
        @media (max-width: 1024px) {
            .data-table {
                min-width: 900px;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                text-align: center;
            }
            
            .page-header h1 {
                font-size: 2.2rem;
            }
            
            .nav-menu {
                flex-direction: column;
                gap: 1rem;
            }
            
            .card {
                padding: 2rem;
            }
            
            .data-table {
                font-size: 0.9rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 1.2rem 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn-sm {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .page-header h1 {
                font-size: 1.8rem;
            }
            
            .empty-state {
                padding: 3rem 1rem;
            }
            
            .empty-state p {
                font-size: 1.1rem;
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

        .card, .alert {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Text Truncation */
        .truncate-text {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 2.8em;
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
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <a href="gerenciar_noticias.php" class="nav-link">Gerenciar Notícias</a>
                    <a href="gerenciar_usuarios.php" class="nav-link">Usuários</a>
                    <a href="logout.php" class="nav-link">Sair</a>
                    
                    <!-- Botão Dark Mode -->
                    <button class="theme-toggle" id="themeToggle" aria-label="Alternar tema">
                        <span class="theme-icon">🌙</span>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-header">
            <h1>Gerenciar Notícias</h1>
            <a href="cadastrar_noticias.php" class="btn btn-success">
                📝 Nova Notícia
            </a>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <?php if ($noticias): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Título</th>
                                <th style="width: 15%;">Autor</th>
                                <th style="width: 15%;">Data</th>
                                <th style="width: 15%;">Status</th>
                                <th style="width: 25%;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($noticias as $noticia): ?>
                                <tr>
                                    <td>
                                        <div class="news-title truncate-text" title="<?= htmlspecialchars($noticia['titulo']) ?>">
                                            <?= htmlspecialchars($noticia['titulo']) ?>
                                        </div>
                                        <?php if ($noticia['imagem']): ?>
                                            <div class="news-image-indicator">
                                                📷 Com imagem
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($noticia['autor_nome']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($noticia['data_publicacao'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $noticia['status'] ?>">
                                            <?= ucfirst($noticia['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="noticia.php?id=<?= $noticia['id'] ?>" 
                                               class="btn btn-primary btn-sm"
                                               title="Visualizar notícia">
                                                👁️ Ver
                                            </a>
                                            <a href="cadastrar_noticias.php?edit=<?= $noticia['id'] ?>" 
                                               class="btn btn-warning btn-sm"
                                               title="Editar notícia">
                                                ✏️ Editar
                                            </a>
                                            <a href="?action=toggle_status&id=<?= $noticia['id'] ?>" 
                                               class="btn btn-sm"
                                               style="background: <?= $noticia['status'] == 'publicada' ? 'linear-gradient(135deg, #ffe58a, #ffd93d)' : 'linear-gradient(135deg, #6ee7a7, #4cd964)' ?>; 
                                                      color: <?= $noticia['status'] == 'publicada' ? '#5a3e85' : 'white' ?>;"
                                               title="<?= $noticia['status'] == 'publicada' ? 'Mudar para rascunho' : 'Publicar notícia' ?>">
                                                <?= $noticia['status'] == 'publicada' ? '📁 Arquivar' : '📤 Publicar' ?>
                                            </a>
                                            <a href="?action=delete&id=<?= $noticia['id'] ?>" 
                                               class="btn btn-danger btn-sm"
                                               title="Excluir notícia"
                                               onclick="return confirm('Tem certeza que deseja excluir esta notícia?')">
                                                🗑️ Excluir
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Nenhuma notícia cadastrada.</p>
                    <a href="cadastrar_noticias.php" class="btn btn-success">
                        📝 Criar Primeira Notícia
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>CamposAgora</h3>
                    <p>Sua fonte confiável de informações atualizadas</p>
                </div>
                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <a href="index.php">Home</a>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="gerenciar_noticias.php">Gerenciar Notícias</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 CamposAgora. Desenvolvido por <strong>Rafael B. Moog</strong></p>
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
</body>
</html>