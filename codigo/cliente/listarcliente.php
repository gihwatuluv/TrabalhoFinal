<?php
require_once "../funcionario/verifica.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
     <link rel="stylesheet" href="../estilo.css">
    <meta charset="UTF-8">
    <title>Lista de clientes</title>

    <!-- <style>
        div {
            border-style: solid;
        }

        .clientes {
            border-color: blue;
            padding: 10px;
        }

        .cliente {
            border-color: red;
            padding: 10px;
            margin: 10px;
        }
    </style> -->
</head>

<body>
    <h2>Lista de clientes</h2>

    <div class="clientes">
        <?php
        require_once "../conexao.php";

        $sql = "SELECT idcliente, nome, email
                FROM cliente;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $clientes = mysqli_stmt_get_result($comando);

        while ($cliente = mysqli_fetch_array($clientes)) {
            $idcliente = $cliente['idcliente'];
            $nome = $cliente['nome'];
            $email = $cliente['email'];

            echo "<div class='cliente'>";

            echo $idcliente;
            echo "<br>";

            echo "Nome: " . htmlspecialchars($nome);
            echo "<br>";

            echo "Email: " . htmlspecialchars($email);
            echo "<br><br>";

            echo "<a href='editar.php?idcliente=$idcliente'>Editar cliente</a>";

            echo "</div>";
        }
        ?>
    </div>

</body>
</html>