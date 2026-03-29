<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>

    <!-- CSS -->
    <link rel="stylesheet" href="dash.css">

    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <main>
        <div class="header-content">
            <h2>Gestão de Usuários</h2>
            <p>Visualize e gerencie as permissões dos usuários do sistema.</p>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Acesso</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>   
                </thead>

                <tbody>
                    <tr>
                        <td>01</td>
                        <td>Nicoly Seixas</td>
                        <td>nicolyseixas123@gmail.com</td>
                        <td>Administrador</td>
                        <td><span class="badge ativo">Ativo</span></td>  
                        <td>
                            <button class="btn-icon">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>01</td>
                        <td>Pablo Mateus</td>
                        <td>pablomateus321@gmail.com</td>
                        <td>Usuário</td>
                        <td><span class="badge ativo">Ativo</span></td>  
                        <td>
                            <button class="btn-icon">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>02</td>
                        <td>Emily Seixas</td>
                        <td>emilyseixas28@gmail.com</td>
                        <td>Editor</td>
                        <td><span class="badge inativo">Inativo</span></td>
                        <td>
                            <button class="btn-icon">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- BOTÃO CENTRALIZADO -->
        <div class="cad-container">
            <a href="cad-usuarios.php" class="btn">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

    </main>

</body>
</html>