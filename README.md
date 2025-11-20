📰 CampusAgora - Portal de Notícias
Um sistema completo de portal de notícias desenvolvido em PHP com interface moderna e responsiva.

🚀 Sobre o Projeto
O CampusAgora é um portal de notícias desenvolvido para gerenciar e publicar conteúdo de forma eficiente. O sistema conta com painel administrativo, gerenciamento de usuários, publicação de notícias e interface moderna com suporte a dark mode.

✨ Características
🎨 Design Moderno - Interface com glassmorphism e gradientes

🌙 Dark Mode - Alternância entre tema claro e escuro

📱 Responsivo - Adaptável para todos os dispositivos

🔐 Sistema de Autenticação - Login e cadastro de usuários

👥 Gestão de Usuários - Diferentes níveis de acesso (Admin/User)

📝 Publicação de Notícias - Criação e edição de conteúdo

🖼️ Upload de Imagens - Suporte a imagens para notícias

⚡ Performance - Código otimizado e rápido

🛠️ Tecnologias Utilizadas
PHP 8.0+ - Backend e lógica de negócio

MySQL - Banco de dados

HTML5 - Estrutura semântica

CSS3 - Estilos modernos com Glassmorphism

JavaScript - Interatividade e validações

Font: Poppins - Tipografia moderna

📋 Pré-requisitos
Servidor web (Apache/Nginx)

PHP 8.0 ou superior

MySQL 5.7 ou superior

Extensão PDO habilitada

🚀 Instalação
1. Clone o repositório
bash
git clone https://github.com/seu-usuario/campusagora.git
cd campusagora
2. Configure o banco de dados
sql
CREATE DATABASE portal_noticias;
USE portal_noticias;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'user') DEFAULT 'user',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    conteudo TEXT NOT NULL,
    imagem VARCHAR(255),
    autor_id INT,
    status ENUM('publicada', 'rascunho') DEFAULT 'rascunho',
    data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id)
);
3. Configure as variáveis de ambiente
Crie o arquivo config.php com as configurações do banco:

php
<?php
// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'portal_noticias');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');

// Configurações do Sistema
define('SITE_NAME', 'CampusAgora');
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Iniciar sessão
session_start();

// Funções auxiliares
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function generatePasswordHash($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}
?>
4. Configure o servidor web
Certifique-se que o diretório uploads/ tem permissão de escrita

Configure o document root para a pasta do projeto

👤 Credenciais Padrão
O sistema cria automaticamente um usuário admin ao ser acessado pela primeira vez:

Admin:

Email: admin@portal.com

Senha: qualquer uma (modo teste ativado)

🗂️ Estrutura do Projeto
text
campusagora/
├── index.php              # Página inicial
├── login.php              # Página de login
├── cadastro.php           # Página de cadastro
├── dashboard.php          # Painel administrativo
├── gerenciar_noticias.php # Gerenciamento de notícias
├── gerenciar_usuarios.php # Gerenciamento de usuários
├── cadastrar_noticias.php # Cadastro de notícias
├── mudar_senha.php        # Alteração de senha
├── noticia.php            # Visualização de notícia individual
├── logout.php             # Logout do sistema
├── config.php             # Configurações do sistema
├── database.php           # Conexão com banco de dados
├── header.php             # Cabeçalho do site
├── footer.php             # Rodapé do site
├── uploads/               # Diretório de uploads
├── js/                    # Arquivos JavaScript
│   ├── dark_mode.js       # Controle do tema
│   ├── script.js          # Scripts gerais
│   └── weather.js         # Widget de clima
└── css/                   # Arquivos CSS
    ├── style.css          # Estilos principais
    └── dark_mode.css      # Estilos do dark mode
🎨 Funcionalidades
Para Usuários Comuns
📖 Visualizar notícias

👤 Criar conta

🔐 Fazer login

🔒 Alterar senha

Para Administradores
📊 Dashboard com estatísticas

📝 Criar e editar notícias

🖼️ Upload de imagens

👥 Gerenciar usuários

📋 Alterar status de notícias

🗑️ Excluir conteúdo

🎯 Recursos de Design
Glassmorphism - Efeito de vidro fosco

Gradientes Modernos - Paleta de cores vibrante

Animações Suaves - Transições CSS

Ícones Visuais - Emojis para melhor UX

Tipografia Moderna - Fonte Poppins

Layout Responsivo - Mobile-first

🔧 Configurações Personalizáveis
Cores (CSS Variables)
css
:root {
    --primary-color: #ff6ec7;
    --secondary-color: #6ecbff;
    --text-color: #5a3e85;
    --bg-color: #fff7d6;
    /* ... */
}
Configurações do Sistema
Tamanho máximo de upload

Tipos de arquivo permitidos

Nome do site

Configurações de banco

🐛 Solução de Problemas
Problemas Comuns
Erro de conexão com banco de dados

Verifique as credenciais no config.php

Certifique-se que o banco existe

Upload de imagens não funciona

Verifique permissões da pasta uploads/

Confirme o tamanho máximo permitido

CSS não carrega

Verifique caminhos dos arquivos

Confirme permissões do servidor

🤝 Contribuindo
Fork o projeto

Crie uma branch para sua feature (git checkout -b feature/AmazingFeature)

Commit suas mudanças (git commit -m 'Add some AmazingFeature')

Push para a branch (git push origin feature/AmazingFeature)

Abra um Pull Request

📝 Licença
Este projeto está sob a licença MIT. Veja o arquivo LICENSE para detalhes.

👨‍💻 Desenvolvido por
Rafael B. Moog

Email: rafaelmoogborges@gmail.com

GitHub: @seu-usuario

🙏 Agradecimentos
Comunidade PHP

Contribuidores do projeto

Testadores e usuários