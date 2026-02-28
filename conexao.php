<?php
define('HOST', '127.0.0.1');
define('USUARIO', 'root');
define('SENHA', '171415');
define('DB', 'crud');

$conexao = mysqli_connect(HOST, USUARIO, SENHA, DB) or die('não foi possivel conectar');

?>