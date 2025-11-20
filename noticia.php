<?php
require_once 'config.php';
require_once 'database.php';

// Verificar se foi passado um ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Buscar notícia
try {
    $stmt = $pdo->prepare("
        SELECT n.*, u.nome as autor_nome 
        FROM noticias n 
        LEFT JOIN usuarios u ON n.autor_id = u.id 
        WHERE n.id = ? AND n.status = 'publicada'
    ");
    $stmt->execute([$id]);
    $noticia = $stmt->fetch();
    
    if (!$noticia) {
        $_SESSION['error'] = "Notícia não encontrada ou não está publicada.";
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("Erro ao buscar notícia: " . $e->getMessage());
    $_SESSION['error'] = "Erro ao carregar notícia.";
    header('Location: index.php');
    exit;
}

// Registrar visualização
try {
    $stmt = $pdo->prepare("UPDATE noticias SET visualizacoes = visualizacoes + 1 WHERE id = ?");
    $stmt->execute([$id]);
} catch (PDOException $e) {
    error_log("Erro ao atualizar visualizações: " . $e->getMessage());
}

// Buscar notícias relacionadas
try {
    $stmt = $pdo->prepare("
        SELECT n.*, u.nome as autor_nome 
        FROM noticias n 
        LEFT JOIN usuarios u ON n.autor_id = u.id 
        WHERE n.id != ? AND n.status = 'publicada' 
        ORDER BY n.data_publicacao DESC 
        LIMIT 3
    ");
    $stmt->execute([$id]);
    $noticiasRelacionadas = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Erro ao buscar notícias relacionadas: " . $e->getMessage());
    $noticiasRelacionadas = [];
}

// Função para formatar o conteúdo
function formatarConteudo($conteudo) {
    if (strip_tags($conteudo) !== $conteudo) {
        return $conteudo;
    } else {
        return nl2br(htmlspecialchars($conteudo, ENT_QUOTES, 'UTF-8'));
    }
}

// Função para resumir texto
function resumirTexto($texto, $limite = 150) {
    $texto = strip_tags($texto);
    if (strlen($texto) <= $limite) {
        return $texto;
    }
    return substr($texto, 0, $limite) . '...';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($noticia['titulo']) ?> - CampusAgora</title>
    <meta name="description" content="<?= resumirTexto($noticia['conteudo'], 160) ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($noticia['titulo']) ?>">
    <meta property="og:description" content="<?= resumirTexto($noticia['conteudo'], 160) ?>">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?= "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?>">
    <?php if ($noticia['imagem']): ?>
    <meta property="og:image" content="<?= "http://" . $_SERVER['HTTP_HOST'] ?>/uploads/<?= $noticia['imagem'] ?>">
    <?php endif; ?>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Style */
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .breadcrumb {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb span {
            color: #333;
            font-weight: 500;
        }

        .article-header h1 {
            font-size: 2.5rem;
            color: #2d3748;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .article-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-top: 2px solid #e2e8f0;
            border-bottom: 2px solid #e2e8f0;
        }

        .meta-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .author {
            font-weight: 600;
            color: #667eea;
            font-size: 1.1rem;
        }

        .publish-date, .views {
            color: #718096;
            font-size: 0.9rem;
        }

        .admin-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-warning {
            background: #f6ad55;
            color: white;
        }

        .btn-warning:hover {
            background: #ed8936;
        }

        .btn-danger {
            background: #fc8181;
            color: white;
        }

        .btn-danger:hover {
            background: #f56565;
        }

        /* Article Content */
        .article-content-wrapper {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .article-image {
            margin: 30px 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .article-image img {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
            display: block;
        }

        .article-content {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #2d3748;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        /* Share Buttons */
        .share-buttons {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .share-buttons span {
            display: block;
            margin-bottom: 15px;
            font-weight: 600;
            color: #2d3748;
        }

        .btn-share {
            padding: 12px 25px;
            margin: 0 8px;
            border-radius: 25px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .facebook { 
            background: linear-gradient(135deg, #3b5998, #4c70ba);
        }
        .twitter { 
            background: linear-gradient(135deg, #1da1f2, #3ab6f9);
        }
        .whatsapp { 
            background: linear-gradient(135deg, #25d366, #2fea72);
        }

        .btn-share:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Related News */
        .related-news {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .related-news h2 {
            color: #2d3748;
            margin-bottom: 25px;
            font-size: 1.8rem;
            text-align: center;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .news-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .news-image {
            height: 200px;
            overflow: hidden;
        }

        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .news-card:hover .news-image img {
            transform: scale(1.05);
        }

        .news-content {
            padding: 20px;
        }

        .news-content h3 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 1.2rem;
            line-height: 1.4;
        }

        .news-excerpt {
            color: #718096;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .news-date {
            color: #a0aec0;
            font-size: 0.85rem;
        }

        .read-more {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .read-more:hover {
            color: #764ba2;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .article-header h1 {
                font-size: 1.8rem;
            }

            .article-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .admin-actions {
                width: 100%;
                justify-content: center;
            }

            .article-content-wrapper {
                padding: 25px;
            }

            .share-buttons {
                padding: 20px;
            }

            .btn-share {
                display: block;
                margin: 10px 0;
                text-align: center;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="page-header">
            <nav class="breadcrumb">
                <a href="index.php">Home</a> &raquo;
                <span><?= htmlspecialchars($noticia['titulo']) ?></span>
            </nav>
            
            <div class="article-header">
                <h1><?= htmlspecialchars($noticia['titulo']) ?></h1>
                
                <div class="article-meta">
                    <div class="meta-info">
                        <span class="author">Por <?= htmlspecialchars($noticia['autor_nome']) ?></span>
                        <span class="publish-date">
                            Publicado em <?= date('d/m/Y \à\s H:i', strtotime($noticia['data_publicacao'])) ?>
                        </span>
                        <?php if (isset($noticia['visualizacoes'])): ?>
                        <span class="views"><?= $noticia['visualizacoes'] ?> visualizações</span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isAdmin()): ?>
                        <div class="admin-actions">
                            <a href="cadastrar_noticias.php?edit=<?= $noticia['id'] ?>" class="btn btn-warning">
                                ✏️ Editar
                            </a>
                            <a href="gerenciar_noticias.php?action=delete&id=<?= $noticia['id'] ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Tem certeza que deseja excluir esta notícia?')">
                                🗑️ Excluir
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Article Content -->
        <div class="article-content-wrapper">
            <?php if ($noticia['imagem']): ?>
                <div class="article-image">
                    <img src="uploads/<?= htmlspecialchars($noticia['imagem']) ?>" 
                         alt="<?= htmlspecialchars($noticia['titulo']) ?>"
                         loading="lazy">
                </div>
            <?php endif; ?>

            <div class="article-content">
                <?= formatarConteudo($noticia['conteudo']) ?>
            </div>
        </div>

        <!-- Share Buttons -->
        <div class="share-buttons">
            <span>Compartilhar esta notícia:</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode("http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
               target="_blank" class="btn-share facebook">📘 Facebook</a>
            <a href="https://twitter.com/intent/tweet?url=<?= urlencode("http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($noticia['titulo']) ?>" 
               target="_blank" class="btn-share twitter">🐦 Twitter</a>
            <a href="https://wa.me/?text=<?= urlencode($noticia['titulo'] . " - " . "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
               target="_blank" class="btn-share whatsapp">💚 WhatsApp</a>
        </div>

        <!-- Related News -->
        <?php if ($noticiasRelacionadas): ?>
            <section class="related-news">
                <h2>📰 Notícias Relacionadas</h2>
                <div class="news-grid">
                    <?php foreach ($noticiasRelacionadas as $relacionada): ?>
                        <article class="news-card">
                            <?php if ($relacionada['imagem']): ?>
                                <div class="news-image">
                                    <img src="uploads/<?= htmlspecialchars($relacionada['imagem']) ?>" 
                                         alt="<?= htmlspecialchars($relacionada['titulo']) ?>"
                                         loading="lazy">
                                </div>
                            <?php endif; ?>
                            <div class="news-content">
                                <h3><?= htmlspecialchars($relacionada['titulo']) ?></h3>
                                <p class="news-excerpt"><?= resumirTexto($relacionada['conteudo']) ?></p>
                                <div class="news-meta">
                                    <span class="news-date"><?= date('d/m/Y', strtotime($relacionada['data_publicacao'])) ?></span>
                                </div>
                                <a href="noticia.php?id=<?= $relacionada['id'] ?>" class="read-more">Ler mais →</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <script>
        // Efeitos de hover suaves
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.news-card, .btn-share');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s ease';
                });
            });
        });
    </script>
</body>
</html>