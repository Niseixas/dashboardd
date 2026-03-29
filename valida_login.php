<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login2</title>
    <link rel="stylesheet" href="dash.css">
    <!-- ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php
    //Dados de acesso "CHUMBADOS"
    $userMaster = "admin@blog.com";
    $passMaster = "123456";

    //Recebendo via POST
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    if ($email == $userMaster && $senha == $passMaster) {
    //Sucesso: vai para o Dashboard
    header("Location: index.php");
    } else {
        //Erro: Volta para o login com um sinalizador
        header("Location: login.php?erro=1");
    }
    exit();
?>

<?php if (isset($_GET['erro'])): ?>
    <p class="error-alert">Usuário ou senha incorretos!</p>
<?php endif; ?>
</body>
</html>