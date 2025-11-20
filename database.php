<?php
require_once 'config.php';

class Database {
    private $conn;

    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    // Método para criar tabelas se não existirem
    public function createTables() {
        $queries = [
            "CREATE TABLE IF NOT EXISTS usuarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nome VARCHAR(100) NOT NULL,
                email VARCHAR(150) UNIQUE NOT NULL,
                senha VARCHAR(255) NOT NULL,
                tipo ENUM('admin', 'user') DEFAULT 'user',
                data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",

            "CREATE TABLE IF NOT EXISTS noticias (
                id INT AUTO_INCREMENT PRIMARY KEY,
                titulo VARCHAR(200) NOT NULL,
                conteudo TEXT NOT NULL,
                imagem VARCHAR(255),
                autor_id INT,
                data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status ENUM('publicada', 'rascunho') DEFAULT 'publicada',
                FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
            )"
        ];

        foreach ($queries as $query) {
            $this->conn->exec($query);
        }

        // Criar usuário admin padrão se não existir
        $this->createDefaultAdmin();
    }

    private function createDefaultAdmin() {
    $checkAdmin = $this->conn->prepare("SELECT id FROM usuarios WHERE email = 'admin@portal.com'");
    $checkAdmin->execute();

    if ($checkAdmin->rowCount() == 0) {
        // SEMPRE usar este hash fixo para "admin123"
        $passwordHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $createAdmin = $this->conn->prepare(
            "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'admin')"
        );
        $createAdmin->execute(['Administrador', 'admin@portal.com', $passwordHash]);
        
        echo "<!-- Admin criado com senha fixa -->";
    }
  }
}
// Criar instância global
$database = new Database();
$pdo = $database->getConnection();
$database->createTables();
?>