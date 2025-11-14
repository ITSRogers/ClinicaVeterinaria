<?php
require("../conexao.php");
require("../cabecalho.php");

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tutores WHERE id = ?");
$stmt->execute([$id]);
$t = $stmt->fetch();
?>

<h2>Editar Tutor</h2>
<form action="atualizar.php" method="post">
  <input type="hidden" name="id" value="<?= $t['id'] ?>">

  <label>Nome:</label><br>
  <input type="text" name="nome" value="<?= $t['nome'] ?>" required><br><br>

  <label>Telefone:</label><br>
  <input type="text" name="telefone" value="<?= $t['telefone'] ?>"><br><br>

  <label>Email:</label><br>
  <input type="email" name="email" value="<?= $t['email'] ?>"><br><br>

  <label>Endereço:</label><br>
  <input type="text" name="endereco" value="<?= $t['endereco'] ?>"><br><br>

  <input type="submit" value="Atualizar" class="btn btn-success">
  <a href="index.php" class="btn btn-info">Voltar</a>
</form>

<?php require("../rodape.php"); ?>
