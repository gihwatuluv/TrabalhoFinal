<?php
require_once "../funcionario/verifica.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de clientes</title>
    <link rel="stylesheet" href="../estilo.css">
</head>

<body>
    <h2>Lista de clientes</h2>

    <div class="clientes">
        <?php
        require_once "../conexao.php";

        $sql = "SELECT idcliente, nome, email, foto
                FROM cliente;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $clientes = mysqli_stmt_get_result($comando);

        while ($cliente = mysqli_fetch_array($clientes)) {
            $idcliente = $cliente['idcliente'];
            $nome = $cliente['nome'];
            $email = $cliente['email'];
            $foto = $cliente['foto'];

            echo "<div class='cliente'>";

            echo "<img src='../fotos_cliente/$foto'>";
            echo "<br>";

            echo $idcliente;
            echo "<br>";

            echo "Nome: " . htmlspecialchars($nome);
            echo "<br>";

            echo "Email: " . htmlspecialchars($email);
            echo "<br><br>";

            echo "<a href='editar.php?idcliente=$idcliente' class='botao_voltar'>Editar cliente</a>";

            echo "</div>";
        }
        ?>
    </div>

    <a href="../funcionario/principal_funcionario.php" class="botao_voltar">
        Voltar
    </a>

</body>
</html>