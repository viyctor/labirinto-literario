<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require 'banco/cons.php';
$conn = new mysqli($server, $user, $password, $db, 3307);
if ($conn->connect_error) {
    die('Falha de conexão.');
}
$conn->set_charset('utf8mb4');


$login = $_SESSION['usuario'];
$stmt = $conn->prepare('SELECT cpf FROM acesso WHERE login=?');
$stmt->bind_param('s', $login);
$stmt->execute();
$registro = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$registro) {
    $conn->close();
    die('Usuário não encontrado.');
}
$cpf = $registro['cpf'];
$nome = trim($_POST['nome'] ?? '');
$endereco = trim($_POST['endereco'] ?? '');
$bairro = trim($_POST['bairro'] ?? '');
$cidade = trim($_POST['cidade'] ?? '');
$estado = strtoupper(trim($_POST['estado'] ?? ''));
$cep = trim($_POST['cep'] ?? '');
$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $_SESSION['perfil_msg'] = 'Informe um e-mail válido.';
    header('Location: perfil.php');
    exit;
}
if ($nome === '' || $endereco === '' || $bairro === '' || $cidade === '' || strlen($estado) !== 2 || $cep === '') {
    $_SESSION['perfil_msg'] = 'Preencha corretamente todos os campos.';
    header('Location: perfil.php');
    exit;
}
$stmt = $conn->prepare('UPDATE usuarios SET nome=?,endereco=?,bairro=?,cidade=?,estado=?,cep=?,email=? WHERE cpf=?');
$stmt->bind_param('ssssssss', $nome, $endereco, $bairro, $cidade, $estado, $cep, $email, $cpf);
$stmt->execute();
$stmt->close();
if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $_SESSION['perfil_msg'] = 'A foto não foi enviada. Verifique se tem até 2 MB.';
        header('Location: perfil.php');
        exit;
    }
    $tipo = mime_content_type($_FILES['foto']['tmp_name']);
    $exts = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($exts[$tipo])) {
        $_SESSION['perfil_msg'] = 'Formato inválido. Use JPG, PNG ou WEBP.';
        header('Location: perfil.php');
        exit;
    }
    $dir = 'img/perfil/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $novo = $dir . preg_replace('/[^0-9]/', '', $cpf) . '.' . $exts[$tipo];
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $novo)) {
        $foto = $novo;
        $stmt = $conn->prepare('UPDATE usuarios SET foto=? WHERE cpf=?');
        $stmt->bind_param('ss', $foto, $cpf);
        $stmt->execute();
        $stmt->close();
        $_SESSION['foto'] = $foto;
    }
}
$_SESSION['usuario_nome'] = $nome;
$_SESSION['perfil_msg'] = 'Perfil atualizado com sucesso!';
$conn->close();
header('Location: perfil.php');
exit;