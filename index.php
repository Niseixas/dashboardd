<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tarefas</title>
<link rel="stylesheet" href="dash.css">
</head>

<body>

<header>
    <h1>Dashboard tarefas</h1>
</header>

<div class="dashboard-container">

    <nav>
        <ul>
            <li><a href="#">Início</a></li>
            <li><a href="#">Estudos</a></li>    
            <li><a href="#">Alimentação</a></li>
            <li><a href="#">Configuração</a></li>
        </ul>

        <div class="perfil-usuario">
            <img src="https://ui-avatars.com/api/?name=Nicoly+Seixas&background=060273&color=52FCFF" alt="avatar">
            <span>Nicoly Seixas</span>
        </div>
    </nav>

    <main>

        <section class="container-cards">

            <article>
                <h2>Módulo de estudos</h2>
                <p>Veja seus materiais aqui e acesse suas aulas.</p>
                <a href="#" class="btn">Acessar</a>
            </article>

            <article>
                <h2>Plano de Alimentação</h2>
                <p>Veja seu plano alimentar e gerencie sua dieta</p>
                <a href="#" class="btn">Acessar</a>
            </article>
        
            <article>
                <h2>Monte seu plano</h2>
                <p>Gerencie e crie seus planos por aqui</p>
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