<?php
require("../conexao.php");
require("../cabecalho.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        header("Location: ../tutores/index.php?msg=Bem-vindo, ".$user['nome']."!&tipo=sucesso");
        exit;
    } else {
        header("Location: login.php?msg=Usuário ou senha incorretos.&tipo=erro");
        exit;
    }
}
?>
<h2>Login</h2>
<form action="" method="post">
<label>Email:</label>
<input type="email" name="email" required>
<label>Senha:</label>
<input type="password" name="senha" required>
<br><br>
<input type="submit" value="Entrar" class="btn btn-green">
<a href="register.php" class="btn btn-secondary">Criar conta</a>
</form>
<?php require("../rodape.php"); ?>
