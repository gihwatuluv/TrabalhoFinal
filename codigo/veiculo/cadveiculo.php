<?php
require_once "verifica.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de veículos</title>
     <link rel="stylesheet" href="../estilo.css">
</head>

<body>
    <h2>Cadastro de veículos</h2>

    <form action="salvarveiculo.php" method="post">

        Placa: <br>
        <input type="text" name="placa"> <br><br>

        Modelo: <br>
        <input type="text" name="modelo"> <br><br>

        Cor: <br>
        <input type="text" name="cor"> <br><br>

        Ano: <br>
        <input type="text" name="ano"> <br><br>

        

    

        <input type="submit" value="Salvar" class="botao_logar">

    </form>  
</body>

</html>