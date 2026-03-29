    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
    <link rel="stylesheet" href="dash.css">
    <!-- ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    </head>

    <body>

    <div class="dashboard-container">
        
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="#">Projetos</a></li>    
                <li><a href="#">Relatórios</a></li>
                <li><a href="#">Configurações</a></li>
            </ul>

            <div class="perfil-usuario">
                <img src="https://ui-avatars.com/api/?name=Nicoly+Seixas&background=060273&color=52FCFF" alt="avatar">
                <span>Nicoly</span>
            </div>
        </nav>

        <main>

            <section class="container-cards">

                <article>
                    <h2>Módulo de Usuários</h2>
                    <p>Gerencie os acessos e permissões dos sistema nesta área.</p>
                    <a href="usuarios.php" class="btn">Acessar</a>
                </article>

                <article>
                    <h2>Relatórios de Vendas</h2>
                    <p>Acompanhe os gráficos de desempenhos deste mês.</p>
                    <a href="#" class="btn">Acessar</a>
                </article>
            
                <article>
                    <h2>Configurações de Servidor </h2>
                    <p>Ajuste as portas do Apache e o banco de dados.</p>
                    <a href="#" class="btn">Acessar</a>
                </article>

            </section>

        </main>

    </div>

    <footer>
    <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na Aula Web 1</p>    
    </footer>

    </body>
    </html>