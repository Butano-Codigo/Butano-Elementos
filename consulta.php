<?php
include "conexao.php";
$resultado = null;
$mensagem = "";

if (isset($_POST['consultar'])) {
    $pesquisa = $_POST['pesquisa'];
    $sql = "SELECT * FROM elementos WHERE nome = ? OR simbolo = ?";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ss", $pesquisa, $pesquisa);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);
    if (mysqli_num_rows($resultado) == 0) {
        $mensagem = "Elemento não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="menu">
        <a href="index.php">Início</a>
        <a href="consulta.php">Consulta</a>
        <a href="cadastro.php">Cadastro</a>
    </div>
    <div class="container">
     <h1>Consultar Elementos</h1>
        <form method="POST">

            <label>Digite o nome ou símbolo do elemento:</label>

            <input type="text" name="pesquisa" required>

            <button type="submit" name="consultar">
                Consultar
            </button>
        </form>

        <?php
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $elemento = mysqli_fetch_assoc($resultado);
        ?>
            <div class="resultado">
                <h2><?php echo htmlspecialchars($elemento['nome']); ?></h2>
                <p>
                    <strong>Símbolo:</strong>
                    <?php echo htmlspecialchars($elemento['simbolo']); ?>
                </p>
                <p>
                    <strong>Número atômico:</strong>
                    <?php echo $elemento['numero_atomico']; ?>
                </p>
                <p>
                    <strong>Grupo químico:</strong>
                    <?php echo htmlspecialchars($elemento['grupo_quimico']); ?>
                </p>
            </div>
        <?php
        }
        if ($mensagem != "") {
            echo "<p>" . $mensagem . "</p>";
        }
        ?>
    </div>
</body>
</html>
