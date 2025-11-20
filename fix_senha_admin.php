<?php
require_once 'config.php';
require_once 'database.php';

echo "<h2>🔧 Configurando Senha Fixa para Admin</h2>";

// SENHA FIXA QUE SEMPRE FUNCIONARÁ
$senha_fixa = "admin123";
$senha_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // Hash de "admin123"

try {
    // Verificar se admin existe
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = 'admin@portal.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>📋 Admin encontrado. Atualizando para senha fixa...</p>";
        
        // Atualizar para senha fixa
        $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE email = 'admin@portal.com'");
        $stmt->execute([$senha_hash]);
        
        echo "<p style='color: green;'>✅ SENHA FIXA CONFIGURADA!</p>";
        echo "<p><strong>Email:</strong> admin@portal.com</p>";
        echo "<p><strong>Senha:</strong> admin123</p>";
        echo "<p><strong>Hash usado:</strong> " . $senha_hash . "</p>";
        
    } else {
        echo "<p>👤 Criando usuário admin com senha fixa...</p>";
        
        // Criar admin com senha fixa
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'admin')");
        $stmt->execute(['Administrador', 'admin@portal.com', $senha_hash]);
        
        echo "<p style='color: green;'>✅ ADMIN CRIADO COM SENHA FIXA!</p>";
        echo "<p><strong>Email:</strong> admin@portal.com</p>";
        echo "<p><strong>Senha:</strong> admin123</p>";
    }
    
    // Testar a senha
    echo "<h3>🧪 Testando Login:</h3>";
    $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE email = 'admin@portal.com'");
    $stmt->execute();
    $senha_db = $stmt->fetchColumn();
    
    if (password_verify('admin123', $senha_db)) {
        echo "<p style='color: green;'>✅ SENHA FUNCIONANDO! Login deve funcionar.</p>";
    } else {
        echo "<p style='color: red;'>❌ SENHA NÃO FUNCIONA. Hash incorreto.</p>";
    }
    
    echo "<p><a href='login.php' style='background: #2a5298; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🎯 IR PARA LOGIN</a></p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}
?>