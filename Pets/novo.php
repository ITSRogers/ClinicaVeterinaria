<?php
require("../conexao.php");
require("../cabecalho.php");
$tutores = $pdo->query("SELECT * FROM tutores")->fetchAll();
?>
<h2>Novo Pet</h2>
<form action="inserir.php" method="post">
<label>Nome:</label>
<input type="text" name="nome" required>
<label>Espécie:</label>
<input type="text" name="especie">
<label>Raça:</label>
<input type="text" name="raca">
<label>Idade:</label>
<input type="number" name="idade">
<label>Tutor:</label>
<select name="id_tutor" required>
    <option value="">Selecione</option>
    <?php foreach($tutores as $t): ?>
        <option value="<?= $t['id'] ?>"><?= $t['nome'] ?></option>
    <?php endforeach; ?>
</select>
<br><br>
<input type="submit" value="Salvar" class="btn btn-green">
<a href="index.php" class="btn btn-secondary">Voltar</a>
</form>
<?php require("../rodape.php"); ?>
