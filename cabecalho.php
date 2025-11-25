<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pagina_atual = basename($_SERVER['PHP_SELF']);
$pagina_publica = in_array($pagina_atual, ['login.php', 'register.php']);
?>

<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Clínica Veterinária</title>
<style>
    body {
        margin: 0;
        font-family: "Segoe UI", sans-serif;
        background-color: #f0f5f1;
        color: #333;
    }
    .navbar {
        background-color: #2e8b57;
        padding: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
    }
    .navbar .brand {
        font-size: 22px;
        font-weight: bold;
        margin-left: 20px;
    }
    .navbar .links a {
        margin-right: 15px;
        text-decoration: none;
        font-weight: bold;
        color: #e0f2e9;
        padding: 6px 10px;
        border-radius: 5px;
        transition: 0.2s;
    }
    .navbar .links a:hover {
        background-color: #246c45;
        color: white;
    }
    .container {
        background-color: white;
        width: 95%;
        max-width: 1200px;
        margin: 30px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        margin-bottom: 20px;
        color: #2e8b57;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        border-radius: 8px;
        overflow: hidden;
    }
    table thead {
        background-color: #2e8b57;
        color: white;
    }
    table th, table td {
        padding: 12px;
        border-bottom: 1px solid #dcdcdc;
        text-align: left;
    }
    table tr:hover {
        background-color: #f1f8f4;
    }
    .btn {
        padding: 8px 14px;
        border: none;
        cursor: pointer;
        border-radius: 6px;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
    }
    .btn-green {
        background-color: #2e8b57;
        color: white;
    }
    .btn-green:hover {
        background-color: #277048;
    }
    .btn-warning {
        background-color: #e39b19;
        color: white;
    }
    .btn-warning:hover {
        background-color: #c88513;
    }
    .btn-danger {
        background-color: #cc3d3d;
        color: white;
    }
    .btn-danger:hover {
        background-color: #a82f2f;
    }
    .btn-secondary {
        background-color: #666;
        color: white;
    }
    .mensagem-flutuante {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #2ecc71;
        color: white;
        padding: 14px 20px;
        border-radius: 6px;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
        font-weight: bold;
        animation: fadeOut 3s forwards;
        z-index: 9999;
    }
    .mensagem-erro {
        background-color: #e74c3c !important;
    }
    @keyframes fadeOut {
        0% { opacity: 1; }
        70% { opacity: 1; }
        100% { opacity: 0; }
    }
</style>
</head>
<body>
<?php if (!$pagina_publica && isset($_SESSION['usuario_id'])): ?>
<div class="navbar">
    <div class="brand">Clínica Veterinária</div>
    <div class="links">
        <a href="/Tutores/index.php">Tutores</a>
        <a href="/Pets/index.php">Pets</a>
        <a href="/Atendimentos/index.php">Atendimentos</a>
        <a href="/Consultas/index.php">Consultas</a>
        <a href="/auth/logout.php">Sair</a>
    </div>
</div>
<?php endif; ?>

<?php if (isset($_GET['msg'])): ?>
  <div class="mensagem-flutuante <?= ($_GET['tipo'] ?? '') === 'erro' ? 'mensagem-erro' : '' ?>">
    <?= htmlspecialchars($_GET['msg']) ?>
  </div>
<?php endif; ?>

<div class="container">