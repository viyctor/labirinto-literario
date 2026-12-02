<?php
session_start();
date_default_timezone_set('America/Bahia');
include "banco/cons.php";
require_once "banco/DLL.php";
require_once "enviar-email.php";

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: alterar-senha.php');
    exit;
}

// Confere o token do formulário.
$token = $_POST['csrf_senha'] ?? '';
if (empty($_SESSION['csrf_senha']) || !hash_equals($_SESSION['csrf_senha'], $token)) {
    http_response_code(403);
    exit('Solicitação inválida. Atualize a página e tente novamente.');
}

$senha_atual = $_POST['senha_atual'] ?? '';
$senha_nova  = $_POST['senha_nova'] ?? '';
$senha_nova2 = $_POST['senha_nova2'] ?? '';

// Mesma regra do cadastro: mínimo de 6 caracteres.
$erro = '';
if ($senha_atual === '') {
    $erro = 'Informe a senha atual.';
} elseif (strlen($senha_nova) < 6) {
    $erro = 'A nova senha deve ter pelo menos 6 caracteres.';
} elseif ($senha_nova !== $senha_nova2) {
    $erro = 'As senhas novas não coincidem.';
} elseif ($senha_nova === $senha_atual) {
    $erro = 'A nova senha deve ser diferente da atual.';
}

if ($erro !== '') {
    $_SESSION['senha_msg'] = $erro;
    header('Location: alterar-senha.php');
    exit;
}

$login = $_SESSION['usuario'];
$conn = conectar($server, $user, $password, $db);

$stmt = $conn->prepare("SELECT a.senha, u.nome, u.email
                        FROM acesso a
                        JOIN usuarios u ON u.cpf = a.cpf
                        WHERE a.login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$dados = $stmt->get_result()->fetch_assoc();
$stmt->close();

// A senha atual precisa estar correta para poder trocar.
if (!$dados || !password_verify($senha_atual, $dados['senha'])) {
    $conn->close();
    $_SESSION['senha_msg'] = 'A senha atual está incorreta.';
    header('Location: alterar-senha.php');
    exit;
}

$novo_hash = password_hash($senha_nova, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE acesso SET senha = ? WHERE login = ?");
$stmt->bind_param("ss", $novo_hash, $login);
$stmt->execute();
$stmt->close();
$conn->close();

// Novo id de sessão e novo token depois de uma mudança sensível.
session_regenerate_id(true);
$_SESSION['csrf_senha'] = bin2hex(random_bytes(32));

// Aviso por e-mail. Se falhar, a senha continua alterada.
$mensagem = 'Senha alterada com sucesso!';
if (!empty($dados['email'])) {
    if (emailSenhaAlterada($dados['email'], $dados['nome'])) {
        $mensagem .= ' Enviamos um aviso para o seu e-mail.';
    } else {
        $mensagem .= ' Não foi possível enviar o aviso por e-mail.';
    }
} else {
    $mensagem .= ' Cadastre um e-mail no seu perfil para receber avisos de segurança.';
}

$_SESSION['perfil_msg'] = $mensagem;
header('Location: perfil.php');
exit;
