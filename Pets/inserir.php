<?php
require("../conexao.php");
$stmt = $pdo->prepare("INSERT INTO pets (nome, especie, raca, idade, id_tutor) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([
    $_POST['nome'],
    $_POST['especie'],
    $_POST['raca'],
    $_POST['idade'],
    $_POST['id_tutor']
]);
header("Location: index.php?msg=Pet cadastrado!&tipo=sucesso");
exit;
