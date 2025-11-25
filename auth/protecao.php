<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /auth/login.php?msg=Faça login primeiro.&tipo=erro");
    exit;
}
