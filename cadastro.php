<?php
include "conexao.php";
$mensagem = "";

if (isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome']);
    $simbolo = trim($_POST['simbolo']);
    $numero = (int) $_POST['numero_atomico'];
    $grupo = trim($_POST['grupo_quimico']);

    //verificacao
    $sql = "SELECT * FROM elementos WHERE simbolo = ? OR numero_atomico = ?";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "si", $simbolo, $numero);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);
    if (mysqli_num_rows($resultado) > 0) {
        $mensagem = "Esse elemento já está cadastrado!";

    } else {
        // inserir
        $sql = "INSERT INTO elementos (nome, simbolo, numero_atomico, grupo_quimico)
                VALUES (?, ?, ?, ?)";
        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($comando, "ssis", $nome, $simbolo, $numero, $grupo);
        if (mysqli_stmt_execute($comando)) {
            $mensagem="Elemento cadastrado com sucesso!";

        } else {
            $mensagem="Erro ao cadastrar elemento: ".mysqli_error($conexao);
        }
    }
}
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="menu">
        <a href="index.php">Início</a>
        <a href="consulta.php">Consulta</a>
        <a href="cadastro.php">Cadastro</a>
    </div>

    <div class="container">
        <h1>Cadastrar Elementos</h1>
        <form method="POST">

            <label>Nome do elemento:</label>
            <input type="text" name="nome" required>
            <label>Símbolo químico:</label>
            <input type="text" name="simbolo" required maxlength="5">
            <label>Número atômico:</label>
            <input type="number" name="numero_atomico" min="1" max="118" required>
            <label>Grupo químico:</label>
            <input type="text" name="grupo_quimico" required>
            <button type="submit" name="cadastrar">
                Cadastrar
            </button>
        </form>
        <p><?php echo htmlspecialchars($mensagem); ?></p>
    </div>
</body>
</html>
