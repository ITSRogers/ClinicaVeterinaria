<?php
require("../cabecalho.php");
$mensagem = "";
$tipoMensagem = "";
if (isset($_GET['msg'])) {
    $mensagem = $_GET['msg'];
    $tipoMensagem = $_GET['tipo'];
}
?>
<style>
    .container-form {
        max-width: 600px;
        margin: 30px auto;
        padding: 25px;
        background: #ffffff;
        border-radius: 12px;
        border-left: 8px solid #2e7d32;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #2e7d32;
    }
    label {
        color: #2e7d32;
        font-weight: bold;
    }
    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #b2dfdb;
        outline: none;
        transition: 0.2s;
    }
    input:focus {
        border-color: #2e7d32;
        box-shadow: 0 0 4px #81c784;
    }
    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        border: none;
        cursor: pointer;
        display: inline-block;
        margin-top: 10px;
    }
    .btn-success {
        background: #2e7d32;
        color: white;
    }
    .btn-success:hover {
        background: #1b5e20;
    }
    .btn-secondary {
        background: #9e9e9e;
        color: white;
    }
    .btn-info {
        background: #1b5e20;
        color: white;
    }
    .btn-secondary:hover {
        background: #616161;
    }
    .btn-info:hover {
        background: #004d40;
    }
    .mensagem {
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 6px;
        text-align: center;
        font-weight: bold;
    }
    .success {
        background: #c8e6c9;
        color: #1b5e20;
        border-left: 6px solid #2e7d32;
    }
    .error {
        background: #ffcdd2;
        color: #b71c1c;
        border-left: 6px solid #b71c1c;
    }
</style>
<div class="container-form">
    <?php if (!empty($mensagem)): ?>
        <div class="mensagem <?= $tipoMensagem ?>">
            <?= htmlspecialchars($mensagem) ?>
        </div>
    <?php endif; ?>
    <h2>Novo Tutor</h2>
    <form action="inserir.php" method="post">
        <label>Nome:<span style="color:red">*</span></label>
        <input type="text" name="nome" required minlength="3">

        <label>Telefone:</label>
        <input type="text" name="telefone" placeholder="(xx) xxxxx-xxxx">

        <label>Email:</label>
        <input type="email" name="email" placeholder="exemplo@gmail.com">

        <label>Endereço:</label>
        <input type="text" name="endereco" required minlength="5">

        <input type="submit" value="Salvar" class="btn btn-success">
        <a href="index.php" class="btn btn-secondary">Voltar</a>
    </form>
</div>
<?php require("../rodape.php"); ?>
