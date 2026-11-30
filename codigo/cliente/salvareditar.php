<?php
require_once "../funcionario/verifica.php";
require_once "../conexao.php";

$idcliente = $_POST['idcliente'];
$nome = $_POST['nome'];
$email = $_POST['email'];

// Verificar se uma nova foto foi selecionada

if ($_FILES['foto']['error'] == UPLOAD_ERR_OK) {

    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));

    // Verificar se o arquivo é uma imagem permitida

    if (!in_array($extensao, array("jpg", "jpeg", "png", "gif", "webp"))
        || !getimagesize($caminho_temporario)) {
        exit("Arquivo invalido.");
    }

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "../fotos_cliente/" . $novo_nome;

    if (!move_uploaded_file($caminho_temporario, $caminho_destino)) {
        exit("Erro ao salvar a foto.");
    }

    // Atualizar nome, email e foto

    $sql = "UPDATE cliente
            SET nome = ?, email = ?, foto = ?
            WHERE idcliente = ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "sssi",
        $nome, $email, $novo_nome, $idcliente);

} else if ($_FILES['foto']['error'] == UPLOAD_ERR_NO_FILE) {

    // Atualizar somente nome e email
    // A foto antiga permanece no banco

    $sql = "UPDATE cliente
            SET nome = ?, email = ?
            WHERE idcliente = ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ssi",
        $nome, $email, $idcliente);

} else {

    exit("Erro no envio da foto.");

}

mysqli_stmt_execute($comando);

header("Location: ../funcionario/principal_funcionario.php");
?>