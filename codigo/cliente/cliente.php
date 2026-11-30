<?php
if (isset($_GET['erro']) && $_GET['erro'] == 'login') {
    echo "<p style='color:red;'>E-mail ou senha incorretos!</p>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../estilo.css">
</head>

<body>

    <div class="login_cliente">
        <form action="verifica_cliente.php" method="post">
            <h1>Login Cliente</h1>
            E-mail: <br>
            <input type="text" name="email"> <br>
            Senha: <br>
            <input type="text" name="senha"> <br>

            <input type="submit" value="Logar" class="botao_logar" >
        </form>

        <a href="cadcliente.php" class="botao_voltar">Nao tenho cadastro.</a>
    </div>
</body>

</html>