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
    <form action="verificar_funcionario.php" method="post">
        E-mail: <br>
        <input type="text" name="email"> <br>
        Senha: <br>
        <input type="text" name="senha"> <br>

        <input type="submit" value="Logar">
    </form>

    <a href="../cliente/cadcliente.php">Sou cliente.</a>
</body>
</html>
