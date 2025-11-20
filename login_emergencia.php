<?php
require_once 'config.php';
require_once 'database.php';

// LOGIN FORÇADO - SEM VERIFICAÇÃO DE SENHA
if ($_POST) {
    $email = $_POST['email'];
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_type'] = $user['tipo'];
        
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Usuário não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Emergencia</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 400px; margin: 50px auto; }
        input, button { width: 100%; padding: 10px; margin: 5px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🚨 Login Emergencial</h2>
        <p><strong>AVISO:</strong> Este login não verifica senha!</p>
        
        <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email do usuário" required 
                   value="admin@portal.com">
            <button type="submit" style="background: red; color: white;">🔓 ACESSAR SEM SENHA</button>
        </form>
        
        <p><strong>Usuários disponíveis:</strong></p>
        <?php
        $stmt = $pdo->query("SELECT email, tipo FROM usuarios");
        while ($user = $stmt->fetch()) {
            echo "<p>📧 {$user['email']} - {$user['tipo']}</p>";
        }
        ?>
    </div>
</body>
</html>