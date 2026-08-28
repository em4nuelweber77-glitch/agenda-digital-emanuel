<?php
include 'conexao.php';
header('Content-Type: application/json');
$id = $_POST['id'] ?? 0;
$nova_tarefa = $_POST['tarefa'] ?? '';
if ($id > 0 && !empty(trim($nova_tarefa))) {
$stmt = mysqli_prepare($conexao, "UPDATE tarefas SET tarefa = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $nova_tarefa, $id);
if (mysqli_stmt_execute($stmt)) {
echo json_encode(["status" => "sucesso", "mensagem" => "Tarefa alterada!"]);
} else {
echo json_encode(["status" => "erro", "mensagem" => "Erro ao alterar."]);
}
} else {
echo json_encode(["status" => "erro", "mensagem" => "Dados inválidos."]);
}
?>