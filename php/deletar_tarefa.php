<?php
include 'conexao.php';
header('Content-Type: application/json');
$id = $_GET['id'] ?? 0;
if ($id > 0) {
$stmt = mysqli_prepare($conexao, "DELETE FROM tarefas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
echo json_encode(["status" => "sucesso"]);
} else {
echo json_encode(["status" => "erro", "mensagem" => "ID inválido"]);
}
?>