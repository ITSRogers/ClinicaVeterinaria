<?php
require("../conexao.php");
require("../cabecalho.php");
$stmt = $pdo->query("SELECT * FROM atendimentos");
$atendimentos = $stmt->fetchAll();
?>
<h2>Lista de Atendimentos</h2>
<a href="novo.php" class="btn btn-green">+ Novo Atendimento</a>
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Descrição</th>
    <th>Ações</th>
</tr>
</thead>
<tbody>
<?php foreach($atendimentos as $a): ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['nome'] ?></td>
    <td><?= $a['descricao'] ?></td>
    <td>
        <a href="editar.php?id=<?= $a['id'] ?>" class="btn btn-warning">Editar</a>
        <a href="excluir.php?id=<?= $a['id'] ?>" onclick="return confirm('Excluir?')" class="btn btn-danger">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require("../rodape.php"); ?>
