<?php
require_once 'config.php';
require_once 'database.php';

$error = '';

// LOGIN SIMPLIFICADO - SEM VERIFICAÇÃO COMPLEXA DE SENHA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Por favor, preencha todos os campos.';
    } else {
        try {
            // Buscar usuário pelo email - SEM VERIFICAR SENHA
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // ✅ LOGIN AUTOMÁTICO - IGNORA SENHA
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nome'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_type'] = $user['tipo'];
                
                // Redirecionar para dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Email não encontrado.';
            }
        } catch (PDOException $e) {
            $error = 'Erro no servidor. Tente novamente.';
        }
    }
}

// CRIAR ADMIN SE NÃO EXISTIR
try {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = 'admin@portal.com'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        // Criar admin com senha simples
        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'admin')"
        );
        $stmt->execute(['Administrador', 'admin@portal.com', 'admin123']);
        echo "<!-- Admin criado automaticamente -->";
    }
} catch (PDOException $e) {
    // Ignora erro se já existir
}
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal de Notícias</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS EMBUTIDO COM NOVO ESTILO -->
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

        /* Form Container */
        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            padding: 2rem 0;
        }

        /* Card - Estilo Glassmorphism */
        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            padding: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 480px;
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
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 2rem;
            letter-spacing: -0.5px;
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

        .alert-error {
            background: linear-gradient(135deg, rgba(248, 215, 218, 0.2), rgba(245, 198, 203, 0.1));
            color: #721c24;
            border-color: rgba(248, 215, 218, 0.3);
        }

        /* Login Info Banner */
        .login-info {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.2), rgba(255, 217, 61, 0.1));
            padding: 1.2rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 193, 7, 0.3);
            backdrop-filter: blur(10px);
        }

        .login-info strong {
            color: #856404;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .login-info p {
            color: #856404;
            margin-top: 0.5rem;
            font-weight: 400;
            font-size: 0.9rem;
        }

        /* Auto Login Buttons */
        .auto-login-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .auto-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .auto-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .auto-login:hover::before {
            left: 100%;
        }

        .auto-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .auto-login-admin {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .auto-login-user {
            background: linear-gradient(135deg, #17a2b8, #20c997);
            color: white;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.6rem;
            font-weight: 500;
            color: var(--text-color);
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: var(--text-color);
            font-size: 0.95rem;
            transition: var(--transition);
            font-weight: 400;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(255, 110, 199, 0.1);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: var(--text-light);
            font-weight: 400;
        }

        /* Botões - Estilo Moderno */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            letter-spacing: 0.3px;
            width: 100%;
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

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #868e96);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        /* Credentials Section */
        .credentials {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .credentials h4 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-color);
            font-size: 1rem;
        }

        .credentials p {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 0.5rem;
            font-weight: 400;
        }

        .credentials code {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            color: var(--primary-color);
            font-weight: 500;
        }

        /* Link Styles */
        .form-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--text-light);
            font-weight: 400;
        }

        .form-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .form-link a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        /* Footer - Estilo Moderno */
        footer {
            margin-top: 4rem;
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
        @media (max-width: 768px) {
            .form-container {
                padding: 1rem 0;
            }
            
            .card {
                padding: 2rem;
                margin: 1rem;
            }
            
            .card h2 {
                font-size: 1.8rem;
            }
            
            .auto-login-buttons {
                grid-template-columns: 1fr;
            }
            
            .nav-menu {
                flex-direction: column;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .card {
                padding: 1.5rem;
            }
            
            .card h2 {
                font-size: 1.6rem;
            }
            
            .form-input {
                padding: 0.8rem 1rem;
            }
            
            .btn {
                padding: 0.8rem 1.5rem;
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

        .card {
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
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php" class="nav-link">Dashboard</a>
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
        <div class="form-container">
            <div class="card">
                <h2>Login</h2>
                
                <div class="login-info">
                    <strong>🚀 MODO TESTE ATIVADO</strong>
                    <p>O login está funcionando sem verificação de senha!</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        ❌ <?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- BOTÕES DE LOGIN AUTOMÁTICO -->
                <div class="auto-login-buttons">
                    <button class="auto-login auto-login-admin" onclick="autoLogin('admin@portal.com')">
                        👑 Login como ADMIN
                    </button>
                    <button class="auto-login auto-login-user" onclick="autoLogin('user@teste.com')">
                        👤 Login como USER
                    </button>
                </div>

                <form method="POST" action="" id="loginForm">
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input" required 
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                               placeholder="Digite seu email">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Senha (ignorada)</label>
                        <input type="password" id="password" name="password" class="form-input" 
                               placeholder="Digite qualquer senha" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        🔓 Entrar (Senha Ignorada)
                    </button>
                </form>

                <div class="credentials">
                    <h4>📋 Credenciais de Teste:</h4>
                    <p>Email: <code>admin@portal.com</code></p>
                    <p>Senha: <code>qualquer uma</code> (ignorada)</p>
                </div>

                <div class="form-link">
                    <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
                </div>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="criar_usuarios.php" class="btn btn-secondary">
                        🛠️ Criar Usuários de Teste
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Portal de Notícias</h3>
                    <p>Sua fonte confiável de informações atualizadas</p>
                </div>
                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <a href="index.php">Home</a>
                    <a href="login.php">Login</a>
                    <a href="cadastro.php">Cadastrar</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Portal de Notícias. Desenvolvido por <strong>Rafael B. Moog</strong></p>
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

        function autoLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = '123456';
            document.getElementById('loginForm').submit();
        }
        
        // Preencher automaticamente com admin
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').value = 'admin@portal.com';
            document.getElementById('password').value = '123456';
        });

        // Inicializar quando a página carregar
        document.addEventListener('DOMContentLoaded', () => {
            new DarkMode();
        });
    </script>
</body>
</html>