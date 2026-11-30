<?php
require_once "../funcionario/verifica.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de agendamentos</title>

    <!-- <style>
        div {
            border-style: solid;
        }

        .agendamentos {
            border-color: blue;
            padding: 10px;
        }

        .agendamento {
            border-color: red;
            padding: 10px;
            margin: 10px;
        }
    </style> -->
     <link rel="stylesheet" href="../estilo.css">
</head>

<body>
    <h2>Lista de agendamentos</h2>

    <div class="agendamentos">
        <?php
        require_once "../conexao.php";

        $sql = "SELECT idagendamento, dia_inicial, dia_final,
                periodo, valor, nome
                FROM agendamento
                INNER JOIN cliente
                ON agendamento.idcliente = cliente.idcliente;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $agendamentos = mysqli_stmt_get_result($comando);

        while ($agendamento = mysqli_fetch_array($agendamentos)) {
            $idagendamento = $agendamento['idagendamento'];
            $dia_inicial = $agendamento['dia_inicial'];
            $dia_final = $agendamento['dia_final'];
            $periodo = $agendamento['periodo'];
            $valor = $agendamento['valor'];
            $nome = $agendamento['nome'];

            echo "<div class='agendamento'>";

            echo $idagendamento;
            echo "<br>";

            echo "Cliente: " . htmlspecialchars($nome);
            echo "<br>";

            echo "Dia inicial: " . $dia_inicial;
            echo "<br>";

            echo "Dia final: " . $dia_final;
            echo "<br>";

            echo "Periodo: " . $periodo;
            echo "<br>";

            echo "Valor: R$ " . $valor;
            echo "<br>";

            echo "Veiculos: <br>";

            $sql = "SELECT modelo FROM veiculo
                    INNER JOIN agendamento_veiculo
                    ON veiculo.idveiculo = agendamento_veiculo.idveiculo
                    WHERE idagendamento = ?";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "i", $idagendamento);

            mysqli_stmt_execute($comando);

            $veiculos = mysqli_stmt_get_result($comando);

            while ($veiculo = mysqli_fetch_array($veiculos)) {
                $modelo = $veiculo['modelo'];

                echo htmlspecialchars($modelo);
                echo "<br>";
            }

            echo "<br>";

            echo "<a href='editar.php?idagendamento=$idagendamento'>Editar agendamento</a>";

            echo "</div>";
        }
        ?>
    </div>

</body>
</html>