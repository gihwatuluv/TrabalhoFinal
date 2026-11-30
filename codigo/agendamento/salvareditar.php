<?php
require_once "../funcionario/verifica.php";
require_once "../conexao.php";

$idagendamento = $_POST['idagendamento'];
$dia_inicial = $_POST['inicio'];
$dia_final = $_POST['final'];
$periodo = $_POST['periodo'];

if (!isset($_POST['veiculo'])) {
    exit("Selecione pelo menos um veiculo.");
}

$veiculo = $_POST['veiculo'];

if ($periodo <= 0 || $dia_final < $dia_inicial) {
    exit("Periodo ou datas invalidas.");
}

// Calcular o novo valor do agendamento

$valor_veiculo = 100;
$quantidade_veiculos = count($veiculo);
$valor = $valor_veiculo * $quantidade_veiculos * $periodo;

// Atualizar o agendamento

$sql = "UPDATE agendamento
        SET dia_inicial = ?, dia_final = ?, periodo = ?, valor = ?
        WHERE idagendamento = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssidi",
    $dia_inicial, $dia_final, $periodo, $valor, $idagendamento);

mysqli_stmt_execute($comando);

// Remover os veículos anteriormente selecionados

$sql = "DELETE FROM agendamento_veiculo
        WHERE idagendamento = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idagendamento);

mysqli_stmt_execute($comando);

// Inserir os veículos selecionados na edição

foreach ($veiculo as $v) {

    $sql = "INSERT INTO agendamento_veiculo (idagendamento, idveiculo)
            VALUES (?, ?)";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ii",
        $idagendamento,
        $v
    );

    mysqli_stmt_execute($comando);
}

header("Location: ../funcionario/principal_funcionario.php");
?>