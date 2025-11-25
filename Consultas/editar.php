<?php
require("../conexao.php");
require("../cabecalho.php");
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM consultas WHERE id=?");
$stmt->execute([$id]);
$c = $stmt->fetch();
$pets = $pdo->query("SELECT pets.*, tutores.nome AS tutor FROM pets 
                     JOIN tutores ON pets.id_tutor = tutores.id")->fetchAll();
$atendimentos = $pdo->query("SELECT * FROM atendimentos")->fetchAll();
?>
<h2>Editar Consulta</h2>
<form action="atualizar.php" method="post">
<input type="hidden" name="id" value="<?= $c['id'] ?>">
<label>Pet:</label>
<select name="id_pet" required>
<?php foreach($pets as $p): ?>
<option value="<?= $p['id'] ?>" <?= $p['id']==$c['id_pet']?'selected':'' ?>>
    <?= $p['nome'] ?> (Tutor: <?= $p['tutor'] ?>)
</option>
<?php endforeach; ?>
</select>
<label>Tutor:</label>
<select name="id_tutor" required>
<?php foreach($pets as $p): ?>
<option value="<?= $p['id_tutor'] ?>" <?= $p['id_tutor']==$c['id_tutor']?'selected':'' ?>>
    <?= $p['tutor'] ?>
</option>
<?php endforeach; ?>
</select>
<label>Atendimento:</label>
<select name="id_atendimento" required>
<?php foreach($atendimentos as $a): ?>
<option value="<?= $a['id'] ?>" <?= $a['id']==$c['id_atendimento']?'selected':'' ?>>
    <?= $a['nome'] ?>
</option>
<?php endforeach; ?>
</select>
<label>Data:</label>
<input type="date" name="data_consulta" value="<?= $c['data_consulta'] ?>" required>
<br><br>
<input type="submit" value="Atualizar" class="btn btn-green">
<a href="index.php" class="btn btn-secondary">Voltar</a>
</form>
<?php require("../rodape.php"); ?>