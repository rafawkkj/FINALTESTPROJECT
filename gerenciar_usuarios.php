<?php
require_once 'config.php';
require_once 'database.php';

// Verificar se usuário está logado e é admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: login.php');
    exit;
}

// Processar ações
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    
    // Não permitir que o admin exclua a si mesmo
    if ($id == $_SESSION['user_id']) {
        $_SESSION['error'] = 'Você não pode modificar seu próprio usuário.';
    } else {
        try {
            if ($action === 'delete') {
                // Verificar se o usuário tem notícias
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM noticias WHERE autor_id = ?");
                $stmt->execute([$id]);
                $hasNews = $stmt->fetchColumn();
                
                if ($hasNews > 0) {
                    $_SESSION['error'] = 'Não é possível excluir usuário que possui notícias.';
                } else {
                    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
                    $stmt->execute([$id]);
                    $_SESSION['success'] = 'Usuário excluído com sucesso!';
                }
            } elseif ($action === 'toggle_admin') {
                $stmt = $pdo->prepare("UPDATE usuarios SET tipo = IF(tipo = 'admin', 'user', 'admin') WHERE id = ?");
                $stmt->execute([$id]);
                $_SESSION['success'] = 'Tipo de usuário atualizado!';
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Erro ao processar ação.';
        }
    }
    
    header('Location: gerenciar_usuarios.php');
    exit;
}

// Buscar todos os usuários
$stmt = $pdo->prepare("SELECT * FROM usuarios ORDER BY data_criacao DESC");
$stmt->execute();
$usuarios = $stmt->fetchAll();

// Mensagens
$success = '';
$error = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Portal de Notícias</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS EMBUTIDO COM NOVO ESTILO E FONTES ATUALIZADAS -->
    <style>
        /* Reset e Base - Estilo Moderno */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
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
            font-weight: 400;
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
            letter-spacing: -0.5px;
        }

        /* Menu - Estilo Moderno */
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-link {
            color: var(--text-color);
            font-weight: 500;
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            font-size: 0.95rem;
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
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.1;
            letter-spacing: -1px;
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
            font-size: 0.95rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(110, 231, 167, 0.2), rgba(76, 217, 100, 0.1));
            color: #155724;
            border-color: rgba(110, 231, 167, 0.3);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(248, 215, 218, 0.2), rgba(245, 198, 203, 0.1));
            color: #721c24;
            border-color: rgba(248, 215, 218, 0.3);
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
            font-size: 0.9rem;
            letter-spacing: 0.3px;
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
            font-size: 0.8rem;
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
            font-size: 0.85rem;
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
            font-weight: 400;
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
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-admin {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .status-user {
            background: linear-gradient(135deg, var(--warning-color), #ffd93d);
            color: #5a3e85;
        }

        /* User Content Styles */
        .user-info {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-color);
            font-size: 0.95rem;
            line-height: 1.3;
        }

        .current-user {
            color: var(--primary-color);
            font-size: 0.75rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            display: inline-block;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-email {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 400;
            word-break: break-all;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .no-actions {
            color: var(--text-light);
            font-size: 0.8rem;
            font-style: italic;
            font-weight: 400;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
        }

        .empty-state p {
            font-size: 1.2rem;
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

        .footer-section h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            letter-spacing: -0.5px;
        }

        .footer-section h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1.5rem;
        }

        .footer-section p {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            font-weight: 400;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: var(--transition);
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 400;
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
            font-weight: 400;
        }

        .footer-bottom strong {
            font-weight: 600;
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
                font-size: 0.85rem;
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
                font-size: 0.75rem;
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
            
            .logo h2 {
                font-size: 1.8rem;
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
            <h1>Gerenciar Usuários</h1>
            <a href="cadastro.php" class="btn btn-success">
                👤 Novo Usuário
            </a>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                ✅ <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                ❌ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <?php if ($usuarios): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Nome</th>
                                <th style="width: 25%;">Email</th>
                                <th style="width: 15%;">Tipo</th>
                                <th style="width: 20%;">Data de Cadastro</th>
                                <th style="width: 15%;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-name">
                                                <?= htmlspecialchars($usuario['nome']) ?>
                                            </div>
                                            <?php if ($usuario['id'] == $_SESSION['user_id']): ?>
                                                <div class="current-user">Você</div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="user-email">
                                            <?= htmlspecialchars($usuario['email']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?= $usuario['tipo'] ?>">
                                            <?= ucfirst($usuario['tipo']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($usuario['data_criacao'])) ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if ($usuario['id'] != $_SESSION['user_id']): ?>
                                                <a href="?action=toggle_admin&id=<?= $usuario['id'] ?>" 
                                                   class="btn btn-sm <?= $usuario['tipo'] == 'admin' ? 'btn-warning' : 'btn-primary' ?>" 
                                                   title="<?= $usuario['tipo'] == 'admin' ? 'Remover privilégios de admin' : 'Tornar administrador' ?>">
                                                    <?= $usuario['tipo'] == 'admin' ? '👑 Remover' : '⭐ Tornar' ?>
                                                </a>
                                                <a href="?action=delete&id=<?= $usuario['id'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   title="Excluir usuário"
                                                   onclick="return confirm('Tem certeza que deseja excluir este usuário?')">
                                                    🗑️ Excluir
                                                </a>
                                            <?php else: ?>
                                                <span class="no-actions">
                                                    Ações não disponíveis
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Nenhum usuário cadastrado.</p>
                    <a href="cadastro.php" class="btn btn-success">
                        👤 Cadastrar Primeiro Usuário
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
                    <a href="gerenciar_usuarios.php">Gerenciar Usuários</a>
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