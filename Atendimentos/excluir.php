<?php
require("../conexao.php");
try {
    $stmt = $pdo->prepare("DELETE FROM atendimentos WHERE id=?");
    $stmt->execute([$_GET['id']]);

    header("Location: index.php?msg=Atendimento excluído!&tipo=sucesso");
    exit;

} catch (PDOException $e) {
    header("Location: index.php?msg=Não é possível excluir: este atendimento já está sendo usado em uma consulta.&tipo=erro");
    exit;
}
