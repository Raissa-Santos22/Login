<?php

// importar a classe

require 'Usuario.class.php';

if (isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = new Usuario();

    $ok = $usuario->cadastrar($nome, $email, $senha);

    echo "<h1>Registro inserido $nome";
}
