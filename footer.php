<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>CampusAgora</h3>
                <p>Sua fonte confiável de informações atualizadas sobre política, economia, tecnologia e muito mais.</p>
            </div>
            <div class="footer-section">
                <h4>Categorias</h4>
                <ul>
                    <li><a href="index.php?categoria=politica">Política</a></li>
                    <li><a href="index.php?categoria=economia">Economia</a></li>
                    <li><a href="index.php?categoria=tecnologia">Tecnologia</a></li>
                    <li><a href="index.php?categoria=educacao">Educação</a></li>
                    <li><a href="index.php?categoria=esportes">Esportes</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Links Rápidos</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="mudar_senha.php">Mudar Senha</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="cadastro.php">Cadastrar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contato</h4>
                <div class="contact-info">
                    <p class="contact-item">
                        <span class="contact-icon">📧</span>
                        <a href="mailto:rafaelmoogborges@gmail.com" class="contact-link">rafaelmoogborges@gmail.com</a>
                    </p>
                    <p class="contact-item">
                        <span class="contact-icon">📱</span>
                        <a href="tel:+5551986075223" class="contact-link">(51) 98607-5223</a>
                    </p>
                    <p class="contact-item">
                        <span class="contact-icon">📍</span>
                        Rio Grande do Sul, RS
                    </p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 CampusAgora. Todos os direitos reservados. Por: <strong>Rafael B. Moog</strong></p>
        </div>
    </div>
</footer>

<!-- CSS CORRETO PARA FOOTER -->
<style>
    /* FOOTER CORRIGIDO */
    footer {
        margin-top: 4rem;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 3rem 0 1rem;
        text-align: center;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
        text-align: left;
    }

    .footer-section {
        word-break: break-word;
    }

    .footer-section h3,
    .footer-section h4 {
        color: white;
        margin-bottom: 1rem;
        font-weight: 700;
        text-align: left;
        word-break: break-word;
        line-height: 1.3;
    }

    .footer-section h3 {
        font-size: 1.4rem;
        border-bottom: 2px solid rgba(255,255,255,0.2);
        padding-bottom: 0.5rem;
    }

    .footer-section h4 {
        font-size: 1.1rem;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding-bottom: 0.3rem;
    }

    .footer-section p {
        color: rgba(255,255,255,0.9);
        line-height: 1.6;
        margin-bottom: 0.5rem;
        text-align: left;
        word-break: break-word;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section ul li {
        margin-bottom: 0.5rem;
    }

    .footer-section ul li a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: var(--transition);
        display: block;
        padding: 0.2rem 0;
        word-break: break-word;
        line-height: 1.4;
    }

    .footer-section ul li a:hover {
        color: white;
        transform: translateX(5px);
        text-decoration: underline;
    }

    /* CONTATO CORRIGIDO */
    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        word-break: break-word;
        line-height: 1.4;
    }

    .contact-icon {
        flex-shrink: 0;
        width: 20px;
        text-align: center;
    }

    .contact-link {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: var(--transition);
        word-break: break-all;
    }

    .contact-link:hover {
        color: white;
        text-decoration: underline;
    }

    /* FOOTER BOTTOM CORRIGIDO */
    .footer-bottom {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255,255,255,0.2);
        text-align: center;
    }

    .footer-bottom p {
        color: rgba(255,255,255,0.8);
        margin: 0;
        word-break: break-word;
        line-height: 1.5;
    }

    .footer-bottom strong {
        color: white;
        font-weight: 700;
    }

    /* RESPONSIVIDADE CORRIGIDA */
    @media (max-width: 1024px) {
        .footer-content {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }
        
        .footer-section h3 {
            font-size: 1.3rem;
        }
        
        .footer-section h4 {
            font-size: 1rem;
        }
    }

    @media (max-width: 768px) {
        footer {
            padding: 2rem 0 1rem;
            margin-top: 2rem;
        }
        
        .footer-content {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            text-align: center;
        }
        
        .footer-section {
            text-align: center;
        }
        
        .footer-section h3,
        .footer-section h4 {
            text-align: center;
        }
        
        .footer-section p {
            text-align: center;
        }
        
        .footer-section ul {
            display: inline-block;
            text-align: left;
        }
        
        .contact-info {
            align-items: center;
        }
        
        .contact-item {
            justify-content: center;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        footer {
            padding: 1.5rem 0 0.8rem;
        }
        
        .footer-content {
            gap: 1rem;
        }
        
        .footer-section h3 {
            font-size: 1.2rem;
        }
        
        .footer-section h4 {
            font-size: 1rem;
        }
        
        .footer-bottom {
            margin-top: 1.5rem;
            padding-top: 1rem;
        }
        
        .footer-bottom p {
            font-size: 0.9rem;
        }
    }

    /* CORREÇÃO PARA LINKS LONGS */
    .footer-section a,
    .contact-link {
        overflow-wrap: break-word;
        word-wrap: break-word;
        hyphens: auto;
    }

    /* ANIMAÇÃO SUAVE */
    .footer-section ul li a,
    .contact-link {
        transition: all 0.3s ease;
    }

    /* DARK MODE CONSISTENTE */
    [data-theme="dark"] footer {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }

    /* MELHORIA DE ACESSIBILIDADE */
    .footer-section a:focus,
    .contact-link:focus {
        outline: 2px solid rgba(255,255,255,0.5);
        outline-offset: 2px;
        border-radius: 2px;
    }

    /* CORREÇÃO PARA LISTAS */
    .footer-section ul li:last-child {
        margin-bottom: 0;
    }

    /* ESTILO PARA CATEGORIAS VAZIAS */
    .footer-section:empty {
        display: none;
    }
</style>