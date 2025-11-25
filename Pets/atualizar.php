<?php
require("../conexao.php");
$stmt = $pdo->prepare("UPDATE pets SET nome=?, especie=?, raca=?, idade=?, id_tutor=? WHERE id=?");
$stmt->execute([
    $_POST['nome'],
    $_POST['especie'],
    $_POST['raca'],
    $_POST['idade'],
    $_POST['id_tutor'],
    $_POST['id']
]);
header("Location: index.php?msg=Pet atualizado!&tipo=sucesso");
exit;
