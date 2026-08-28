<?php
include("conexao.php");

$tarefa = $_POST['tarefa'] ?? '';

if (empty(trim($tarefa))) {
    die("Tarefa inválida");
}

$tarefa = mysqli_real_escape_string($conexao, $tarefa);
$sql = "INSERT INTO tarefas (tarefa) VALUES ('$tarefa')";

if (mysqli_query($conexao, $sql)) {
    header("Location: ../index.php");
    exit;
} else {
    echo "Erro ao salvar: " . mysqli_error($conexao);
}
?>