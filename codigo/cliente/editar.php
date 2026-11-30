<?php
require_once "../funcionario/verifica.php";
?>

<?php
require_once "../conexao.php";

$idcliente = $_GET['idcliente'];

$sql = "SELECT * FROM cliente WHERE idcliente = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idcliente);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$cliente = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar cliente</title>
     <link rel="stylesheet" href="../estilo.css">
</head>

<body>

    <h1>Editar cliente</h1>

    <form action="salvareditar.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="idcliente"
        value="<?php echo $cliente['idcliente']; ?>">

        Nome:
        <br>
        <input type="text" name="nome"
        value="<?php echo htmlspecialchars($cliente['nome']); ?>">
        <br><br>

        Email:
        <br>
        <input type="text" name="email"
        value="<?php echo htmlspecialchars($cliente['email']); ?>">
        <br><br>

        Foto atual:
        <br>
        <img src="../fotos_cliente/<?php echo htmlspecialchars($cliente['foto']); ?>" width="150">
        <br><br>

        Nova foto:
        <br>
        <input type="file" name="foto" accept="image/*">
        <br><br>

        <input type="submit" value="Salvar alterações" class="botao_logar">

    </form>

    <a href="listarclientes.php" botao_voltar>Início</a>

</body>
</html>