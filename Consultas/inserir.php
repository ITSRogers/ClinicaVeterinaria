<?php
require("../conexao.php");
$stmt = $pdo->prepare(
    "INSERT INTO consultas (id_pet, id_tutor, id_atendimento, data_consulta)
     VALUES (?, ?, ?, ?)"
);
$stmt->execute([
    $_POST['id_pet'],
    $_POST['id_tutor'],
    $_POST['id_atendimento'],
    $_POST['data_consulta']
]);
header("Location: index.php?msg=Consulta registrada!&tipo=sucesso");
exit;
