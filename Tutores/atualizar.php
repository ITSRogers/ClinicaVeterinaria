<?php
require("../conexao.php");
try {
    $stmt = $pdo->prepare("UPDATE tutores SET nome=?, telefone=?, email=?, endereco=? WHERE id=?");
    $stmt->execute([
        $_POST['nome'],
        $_POST['telefone'],
        $_POST['email'],
        $_POST['endereco'],
        $_POST['id']
    ]);

    header("Location: index.php?msg=Atualizado com sucesso!&tipo=sucesso");
    exit;
} catch (Exception $e) {
    header("Location: index.php?msg=Erro ao atualizar.&tipo=erro");
    exit;
}
?>
