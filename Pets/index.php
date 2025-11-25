<?php
require("../conexao.php");
require("../cabecalho.php");
$stmt = $pdo->query("SELECT pets.*, tutores.nome AS tutor FROM pets LEFT JOIN tutores ON pets.id_tutor = tutores.id");
$pets = $stmt->fetchAll();
?>
<h2>Lista de Pets</h2>
<a href="novo.php" class="btn btn-green">+ Novo Pet</a>
<table>
<thead>
<tr>
  <th>ID</th>
  <th>Nome</th>
  <th>Espécie</th>
  <th>Raça</th>
  <th>Idade</th>
  <th>Tutor</th>
  <th>Ações</th>
</tr>
</thead>
<tbody>
<?php foreach($pets as $p): ?>
<tr>
  <td><?= $p['id'] ?></td>
  <td><?= $p['nome'] ?></td>
  <td><?= $p['especie'] ?></td>
  <td><?= $p['raca'] ?></td>
  <td><?= $p['idade'] ?></td>
  <td><?= $p['tutor'] ?></td>
  <td>
      <a class="btn btn-warning" href="editar.php?id=<?= $p['id'] ?>">Editar</a>
      <a class="btn btn-danger" 
         onclick="return confirm('Excluir pet?')" 
         href="excluir.php?id=<?= $p['id'] ?>">Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require("../rodape.php"); ?>
