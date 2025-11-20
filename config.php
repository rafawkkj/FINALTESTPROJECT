<?php
session_start();

// Configurações do site
define('SITE_NAME', 'Portal de Notícias');
define('SITE_URL', 'http://localhost/Portal_NoticiaWeb2');
define('DEFAULT_TIMEZONE', 'America/Sao_Paulo');

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'portal_noticias');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configurações de upload
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Configuração de senha padrão para admin ← DEIXE APENAS ESTA
define('DEFAULT_ADMIN_PASSWORD', 'admin123');

// Timezone com tratamento seguro
if (!date_default_timezone_set(DEFAULT_TIMEZONE)) {
    date_default_timezone_set('UTC');
}

// REMOVA ou COMENTE esta linha se existir:
// define('DEFAULT_ADMIN_PASSWORD', 'admin123'); ← REMOVER ESTA

// Função para verificar se usuário está logado
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Função para verificar se é admin
function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

// Função para gerar hash de senha consistente
function generatePasswordHash($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Desativar exibição de erros em produção (remova em desenvolvimento)
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
?>