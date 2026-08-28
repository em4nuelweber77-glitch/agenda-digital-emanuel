console.log("Aplicativo iniciado!");
// Carrega as tarefas automaticamente
document.addEventListener("DOMContentLoaded", carregarTarefas);
// Caso o DOMContentLoaded já tenha passado
if (document.readyState !== "loading") {
carregarTarefas();
}
function mostrarTela(tela) {
let telas = document.querySelectorAll(".tela");
telas.forEach(function(item) {
item.classList.remove("ativa");
});
document.getElementById(tela).classList.add("ativa");
}
function alterarTema() {
let escolha = document.getElementById("tema").value;
if (escolha === "escuro") {
document.body.classList.add("escuro");
localStorage.setItem("tema", "escuro");
} else {
document.body.classList.remove("escuro");
localStorage.setItem("tema", "claro");
}
}
// Carrega as tarefas do banco
async function carregarTarefas() {
try {
const resposta = await fetch('php/listar_tarefas.php');
const tarefas = await resposta.json();
const lista = document.getElementById('listaTarefas');
lista.innerHTML = '';
tarefas.forEach(tarefa => {
lista.innerHTML += `
<li>
<span>${tarefa.tarefa}</span>
<button onclick="editarTarefa(${tarefa.id}, '${tarefa.tarefa.replace(/'/g, "\\'")}')">✏️</button>
<button onclick="deletarTarefa(${tarefa.id})">❌</button>
</li>
`;
});
document.getElementById('contador').innerText = `Total de tarefas: ${tarefas.length}`;
} catch (erro) {
console.error("Erro ao carregar tarefas:", erro);
}
}
// Editar tarefa
function editarTarefa(id, textoAtual) {
const novoTexto = prompt("Digite o novo texto da tarefa:", textoAtual);
if (novoTexto !== null && novoTexto.trim() !== "") {
const formData = new FormData();
formData.append('id', id);
formData.append('tarefa', novoTexto);
fetch('php/editar_tarefa.php', {
method: 'POST',
body: formData
})
.then(response => response.json())
.then(dados => {
if (dados.status === "sucesso") {
carregarTarefas();
} else {
alert(dados.mensagem || "Erro ao editar");
}
});
}
}
// Deletar tarefa
async function deletarTarefa(id) {
if (!confirm("Tem certeza que deseja excluir esta tarefa?")) return;
try {
const resposta = await fetch(`php/deletar_tarefa.php?id=${id}`);
const dados = await resposta.json();
if (dados.status === "sucesso") {
carregarTarefas();
}
} catch (erro) {
console.error("Erro ao deletar:", erro);
}
}
 