<?php
require("../conexao.php");
require("../cabecalho.php");
$sql = "SELECT consultas.*, pets.nome AS pet, tutores.nome AS tutor, atendimentos.nome AS atendimento FROM consultas 
        JOIN pets ON consultas.id_pet = pets.id JOIN tutores ON consultas.id_tutor = tutores.id JOIN atendimentos ON consultas.id_atendimento = atendimentos.id";
$consultas = $pdo->query($sql)->fetchAll();
?>
<h2>Consultas</h2>
<a href="novo.php" class="btn btn-green">+ Nova Consulta</a>
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Pet</th>
    <th>Tutor</th>
    <th>Atendimento</th>
    <th>Data</th>
    <th>Ações</th>
</tr>
</thead>
<tbody>
<?php foreach($consultas as $c): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['pet'] ?></td>
    <td><?= $c['tutor'] ?></td>
    <td><?= $c['atendimento'] ?></td>
    <td><?= $c['data_consulta'] ?></td>
    <td>
        <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-warning">Editar</a>
        <a href="excluir.php?id=<?= $c['id'] ?>" onclick="return confirm('Excluir?')" class="btn btn-danger">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require("../rodape.php"); ?>
