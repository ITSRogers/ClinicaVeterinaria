<?php
require("../conexao.php");
require("../cabecalho.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha]);

        header("Location: login.php?msg=Conta criada com sucesso!&tipo=sucesso");
        exit;
    } catch (PDOException $e) {
        header("Location: register.php?msg=Erro: email já cadastrado.&tipo=erro");
        exit;
    }
}
?>
<h2>Registrar Usuário</h2>
<form action="" method="post">
<label>Nome:</label>
<input type="text" name="nome" required>
<label>Email:</label>
<input type="email" name="email" required>
<label>Senha:</label>
<input type="password" name="senha" required minlength="6">
<br><br>
<input type="submit" value="Registrar" class="btn btn-green">
<a href="login.php" class="btn btn-secondary">Voltar ao login</a>
</form>
<?php require("../rodape.php"); ?>
