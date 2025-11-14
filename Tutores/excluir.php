<?php
require("../conexao.php");
try {
    $stmt = $pdo->prepare("DELETE FROM tutores WHERE id = ?");
    $stmt->execute([$_GET['id']]);

    header("Location: index.php?msg=Excluído com sucesso!&tipo=sucesso");
    exit;
} catch (Exception $e) {
    header("Location: index.php?msg=Erro ao excluir.&tipo=erro");
    exit;
}
?>
