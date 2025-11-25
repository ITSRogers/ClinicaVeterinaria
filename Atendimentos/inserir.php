<?php
require("../conexao.php");
$stmt = $pdo->prepare("INSERT INTO atendimentos (nome, descricao) VALUES (?, ?)");
$stmt->execute([
    $_POST['nome'],
    $_POST['descricao']
]);
header("Location: index.php?msg=Atendimento cadastrado!&tipo=sucesso");
exit;
