<?php
require("../conexao.php");
$stmt = $pdo->prepare("DELETE FROM pets WHERE id=?");
$stmt->execute([$_GET['id']]);
header("Location: index.php?msg=Pet excluído!&tipo=sucesso");
exit;
