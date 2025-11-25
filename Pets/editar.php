<?php
require("../conexao.php");
require("../cabecalho.php");
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM pets WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
$tutores = $pdo->query("SELECT * FROM tutores")->fetchAll();
?>
<h2>Editar Pet</h2>
<form action="atualizar.php" method="post">
<input type="hidden" name="id" value="<?= $p['id'] ?>">
<label>Nome:</label>
<input type="text" name="nome" value="<?= $p['nome'] ?>" required>
<label>Espécie:</label>
<input type="text" name="especie" value="<?= $p['especie'] ?>">
<label>Raça:</label>
<input type="text" name="raca" value="<?= $p['raca'] ?>">
<label>Idade:</label>
<input type="number" name="idade" value="<?= $p['idade'] ?>">
<label>Tutor:</label>
<select name="id_tutor" required>
<?php foreach($tutores as $t): ?>
<option value="<?= $t['id'] ?>" <?= $t['id']==$p['id_tutor'] ? "selected" : "" ?>>
    <?= $t['nome'] ?>
</option>
<?php endforeach; ?>
</select>
<br><br>
<input type="submit" value="Atualizar" class="btn btn-green">
<a href="index.php" class="btn btn-secondary">Voltar</a>
</form>
<?php require("../rodape.php"); ?>
