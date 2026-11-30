<?php
require_once "../funcionario/verifica.php";
?>

<?php
require_once "../conexao.php";

$idagendamento = $_GET['idagendamento'];

$sql = "SELECT * FROM agendamento WHERE idagendamento = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idagendamento);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$agendamento = mysqli_fetch_array($resultado);

// Buscar os veículos que já estão selecionados

$sql = "SELECT idveiculo FROM agendamento_veiculo
        WHERE idagendamento = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idagendamento);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$veiculos_selecionados = array();

while ($linha = mysqli_fetch_array($resultado)) {
    $veiculos_selecionados[] = $linha['idveiculo'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar agendamento</title>
</head>
 <link rel="stylesheet" href="../estilo.css">

<body>

    <h1>Editar agendamento</h1>

    <form action="salvareditar.php" method="POST">

        <input type="hidden" name="idagendamento"
        value="<?php echo $agendamento['idagendamento']; ?>">

        Dia inicial:
        <br>
        <input type="date" name="inicio"
        value="<?php echo $agendamento['dia_inicial']; ?>">
        <br><br>

        Dia final:
        <br>
        <input type="date" name="final"
        value="<?php echo $agendamento['dia_final']; ?>">
        <br><br>

        Periodo:
        <br>
        <input type="number" name="periodo"
        value="<?php echo $agendamento['periodo']; ?>">
        <br><br>

        Veiculos:
        <br>
        
        <div class="veiculo">
        <?php
        $sql = "SELECT * FROM veiculo";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_execute($comando);

        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {
            $idveiculo = $linha['idveiculo'];
            $modelo = htmlspecialchars($linha['modelo']);

            // Verificar se o veículo já estava marcado

            if (in_array($idveiculo, $veiculos_selecionados)) {

                echo "<input type='checkbox' name='veiculo[]' value='$idveiculo' checked> $modelo <br>";

            } else {

                echo "<input type='checkbox' name='veiculo[]' value='$idveiculo'> $modelo <br>";

            }
        }
        ?>

        <br><br>

        <input type="submit" value="Salvar alterações" class="botao_logar">

    </form>

    <a href="listaragendamentos.php" class="botao_voltar">Início</a>

</body>
</html>