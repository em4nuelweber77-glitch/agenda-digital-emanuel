<?php
include 'conexao.php';
header('Content-Type: application/json');

$sql = "SELECT * FROM tarefas ORDER BY id DESC";
$resultado = mysqli_query($conexao, $sql);
$tarefas = [];

while ($linha = mysqli_fetch_assoc($resultado)) {
    $tarefas[] = $linha;
}

echo json_encode($tarefas);
?>