<?php
require("../conexao.php");
$stmt = $pdo->prepare("UPDATE atendimentos SET nome=?, descricao=? WHERE id=?");
$stmt->execute([
    $_POST['nome'],
    $_POST['descricao'],
    $_POST['id']
]);
header("Location: index.php?msg=Atualizado!&tipo=sucesso");
exit;
