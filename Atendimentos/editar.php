<?php
require("../conexao.php");
require("../cabecalho.php");
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM atendimentos WHERE id=?");
$stmt->execute([$id]);
$a = $stmt->fetch();
?>
<h2>Editar Atendimento</h2>
<form action="atualizar.php" method="post">
<input type="hidden" name="id" value="<?= $a['id'] ?>">
<label>Nome:</label>
<input type="text" name="nome" value="<?= $a['nome'] ?>" required>
<label>Descrição:</label>
<textarea name="descricao" style="width:100%; height:120px"><?= $a['descricao'] ?></textarea>
<br><br>
<input type="submit" value="Atualizar" class="btn btn-green">
<a href="index.php" class="btn btn-secondary">Voltar</a>
</form>
<?php require("../rodape.php"); ?>
