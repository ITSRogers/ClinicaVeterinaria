<?php
require("../conexao.php");
$stmt = $pdo->prepare("DELETE FROM consultas WHERE id=?");
$stmt->execute([$_GET['id']]);
header("Location: index.php?msg=Consulta excluída!&tipo=sucesso");
exit;
