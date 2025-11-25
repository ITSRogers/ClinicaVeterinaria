<?php
session_start();
session_destroy();
header("Location: login.php?msg=Você saiu do sistema.&tipo=sucesso");
exit;
