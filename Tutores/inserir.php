<?php
require("../auth/protecao.php");
require("../conexao.php");
try {
    $stmt = $pdo->prepare("INSERT INTO tutores (nome, telefone, email, endereco) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nome'],
        $_POST['telefone'],
        $_POST['email'],
        $_POST['endereco']
    ]);

    header("Location: index.php?msg=Cadastrado com sucesso!&tipo=sucesso");
    exit;

} catch (Exception $e) {
    header("Location: index.php?msg=Erro ao cadastrar.&tipo=erro");
    exit;
}
?>
