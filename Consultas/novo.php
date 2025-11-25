<?php
require("../conexao.php");
require("../cabecalho.php");
$pets = $pdo->query("SELECT pets.*, tutores.nome AS tutor FROM pets 
                     JOIN tutores ON pets.id_tutor = tutores.id")->fetchAll();

$atendimentos = $pdo->query("SELECT * FROM atendimentos")->fetchAll();
?>
<h2>Nova Consulta</h2>
<form action="inserir.php" method="post">
<label>Pet:</label>
<select name="id_pet" required>
    <option value="">Selecione...</option>
    <?php foreach($pets as $p): ?>
        <option value="<?= $p['id'] ?>">
            <?= $p['nome'] ?> (Tutor: <?= $p['tutor'] ?>)
        </option>
    <?php endforeach; ?>
</select>
<label>Tutor (auto):</label>
<select name="id_tutor" required>
    <?php foreach($pets as $p): ?>
        <option value="<?= $p['id_tutor'] ?>">
            <?= $p['tutor'] ?>
        </option>
    <?php endforeach; ?>
</select>
<label>Atendimento:</label>
<select name="id_atendimento" required>
    <option value="">Selecione...</option>
    <?php foreach($atendimentos as $a): ?>
        <option value="<?= $a['id'] ?>"><?= $a['nome'] ?></option>
    <?php endforeach; ?>
</select>
<label>Data da Consulta:</label>
<input type="date" name="data_consulta" required>
<br><br>
<input type="submit" value="Salvar" class="btn btn-green">
<a href="index.php" class="btn btn-secondary">Voltar</a>
</form>
<?php require("../rodape.php"); ?>
