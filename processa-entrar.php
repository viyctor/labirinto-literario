<?php
session_start();
include "banco/cons.php";
require_once "banco/DLL.php";

extract($_POST, EXTR_SKIP);

if (isset($B1)) {
    $login = $login ?? '';
    $senha = $senha ?? '';

    $conn = conectar($server, $user, $password, $db);

    $stmt = $conn->prepare("SELECT a.login, a.senha, u.nome, u.foto
                            FROM acesso a
                            JOIN usuarios u ON u.cpf = a.cpf
                            WHERE a.login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $dados = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    if ($dados && password_verify($senha, $dados['senha'])) {
        // Gera um novo id de sessão ao entrar
        session_regenerate_id(true);
        $_SESSION['usuario']      = $dados['login'];
        $_SESSION['usuario_nome'] = $dados['nome'];
        $_SESSION['foto'] = $dados['foto'] ?? '';

        $destino = 'index.php';
        if (isset($proximo) && $proximo === 'confirmar') {
            $destino = 'confirmar-compra.php';
        }
        header("Location: $destino");
        exit;
    } else {
        $_SESSION['login_erro'] = 'Login ou senha incorretos.';
        header('Location: erro.php?motivo=login');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
