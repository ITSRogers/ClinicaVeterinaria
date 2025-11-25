<?php
require("../conexao.php");
$stmt = $pdo->prepare(
    "UPDATE consultas 
     SET id_pet=?, id_tutor=?, id_atendimento=?, data_consulta=? 
     WHERE id=?"
);
$stmt->execute([
    $_POST['id_pet'],
    $_POST['id_tutor'],
    $_POST['id_atendimento'],
    $_POST['data_consulta'],
    $_POST['id']
]);
header("Location: index.php?msg=Consulta atualizada!&tipo=sucesso");
exit;
