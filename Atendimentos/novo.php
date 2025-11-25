<?php
require("../cabecalho.php");
?>
<h2>Novo Atendimento</h2>
<form action="inserir.php" method="post">
<label>Nome:</label>
<input type="text" name="nome" required>
<label>Descrição:</label>
<textarea name="descricao" style="width:100%; height:120px"></textarea>
<br><br>
<input type="submit" value="Salvar" class="btn btn-green">
<a href="index.php" class="btn btn-secondary">Voltar</a>
</form>
<?php require("../rodape.php"); ?>
