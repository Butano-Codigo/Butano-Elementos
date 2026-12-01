<?php
$conexao = mysqli_connect("localhost", "root", "", "quimica");
if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}
mysqli_set_charset($conexao, "utf8mb4");
?>
