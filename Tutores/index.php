<?php
require("../auth/protecao.php");
require("../conexao.php");
require("../cabecalho.php");

$stmt = $pdo->query("SELECT * FROM tutores");
$tutores = $stmt->fetchAll();
?>

<h2>Lista de Tutores</h2>
<a href="novo.php" class="btn btn-success">+ Novo Tutor</a>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Telefone</th>
      <th>Email</th>
      <th>Endereco</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($tutores as $t): ?>
    <tr>
      <td><?= $t['id'] ?></td>
      <td><?= $t['nome'] ?></td>
      <td><?= $t['telefone'] ?></td>
      <td><?= $t['email'] ?></td>
      <td><?= $t['endereco'] ?></td>
      <td>
        <a href="editar.php?id=<?= $t['id'] ?>" class="btn btn-warning">Editar</a>
        <a href="excluir.php?id=<?= $t['id'] ?>" class="btn btn-danger" onclick="return confirm('Deseja excluir este tutor?')">Excluir</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require("../rodape.php"); ?>
