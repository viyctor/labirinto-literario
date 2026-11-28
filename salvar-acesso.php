<?php
session_start();
include "banco/cons.php";
require_once "banco/DLL.php";
require_once "funcoes.php";
require_once "enviar-email.php";
// EXTR_SKIP: não deixa um campo do formulário sobrescrever $server, $user, $password, $db etc.
extract($_POST, EXTR_SKIP);

if(!isset($_SESSION['cadastro_dados'])){
    header('Location: cadastro-dados.php');
    exit;
}

if(!isset($B1)){
    header('Location: cadastro-acesso.php');
    exit;
}

$dados  = $_SESSION['cadastro_dados'];
$login  = trim($login ?? '');
$senha  = $senha ?? '';
$senha2 = $senha2 ?? '';

// Validação feita no servidor.
$erro = '';
if($login === '' || mb_strlen($login) > 60){
    $erro = 'Informe um login de até 60 caracteres.';
}elseif(strlen($senha) < 6){
    $erro = 'A senha deve ter pelo menos 6 caracteres.';
}elseif($senha !== $senha2){
    $erro = 'As senhas não coincidem.';
}

if($erro !== ''){
    $_SESSION['login_erro'] = $erro;
    header('Location: cadastro-acesso.php');
    exit;
}

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);
$conn = conectar($server, $user, $password, $db);
$resultado = 'ok';

try{
    // Os dados pessoais e o acesso são gravados juntos: ou entram os dois, ou nenhum.
    $conn->begin_transaction();

    $stmt = $conn->prepare("SELECT id FROM acesso WHERE cpf = ?");
    $stmt->bind_param("s", $dados['cpf']);
    $stmt->execute();
    $cpfEmUso = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt = $conn->prepare("SELECT id FROM acesso WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $loginEmUso = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if($cpfEmUso){
        $conn->rollback();
        $resultado = 'cpf';
    }elseif($loginEmUso){
        $conn->rollback();
        $resultado = 'login';
    }else{
        // Se sobrou um cadastro de dados sem login (versão antiga), ele é atualizado.
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, cpf, endereco, bairro, cidade, estado, cep, email) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                                ON DUPLICATE KEY UPDATE nome = VALUES(nome), endereco = VALUES(endereco), 
                                bairro = VALUES(bairro), cidade = VALUES(cidade), estado = VALUES(estado), cep = VALUES(cep), email = VALUES(email)");
        $stmt->bind_param("ssssssss", $dados['nome'], $dados['cpf'], $dados['endereco'], $dados['bairro'], $dados['cidade'], $dados['estado'], $dados['cep'], $dados['email']);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO acesso (login, senha, cpf) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $login, $senha_hash, $dados['cpf']);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
    }
}catch(mysqli_sql_exception $e){
    $conn->rollback();
    if($e->getCode() === 1062){
        $resultado = 'login'; // login repetido (chave UNIQUE) no mesmo instante
    }else{
        error_log('Erro ao finalizar cadastro: ' . $e->getMessage());
        $resultado = 'erro';
    }
}

if($resultado === 'cpf'){
    $conn->close();
    unset($_SESSION['cadastro_dados']);
    $_SESSION['cadastro_erro'] = 'Este CPF já está cadastrado.';
    header('Location: cadastro-dados.php');
    exit;
}
if($resultado === 'login'){
    $conn->close();
    $_SESSION['login_erro'] = 'Este login já está em uso. Escolha outro.';
    header('Location: cadastro-acesso.php');
    exit;
}
if($resultado === 'erro'){
    $conn->close();
    header('Location: erro.php?motivo=generico');
    exit;
}

// Cadastro concluído: agora a foto temporária vira a foto definitiva do CPF.
if(!empty($dados['foto_pendente']) && is_file($dados['foto_pendente'])){
    $ext   = pathinfo($dados['foto_pendente'], PATHINFO_EXTENSION);
    $final = 'img/perfil/' . soNumeros($dados['cpf']) . '.' . $ext;
    foreach(glob('img/perfil/' . soNumeros($dados['cpf']) . '.*') as $antiga){ unlink($antiga); }
    if(rename($dados['foto_pendente'], $final)){
        $stmt = $conn->prepare("UPDATE usuarios SET foto = ? WHERE cpf = ?");
        $stmt->bind_param("ss", $final, $dados['cpf']);
        $stmt->execute();
        $stmt->close();
    }
}
$conn->close();

// E-mail de boas-vindas (se falhar, o cadastro continua valendo; o erro vai para o log).
emailBoasVindas($dados['email'], $dados['nome']);

unset($_SESSION['cadastro_dados']);

header('Location: login.php');
exit;
?>