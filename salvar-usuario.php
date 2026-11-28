<?php
session_start();
include "banco/cons.php";
require_once "banco/DLL.php";
require_once "funcoes.php";
// EXTR_SKIP: não deixa um campo do formulário sobrescrever $server, $user, $password, $db etc.
extract($_POST, EXTR_SKIP);

if(!isset($B1)){
    header('Location: cadastro-dados.php');
    exit;
}

$nome     = trim($nome ?? '');
$cpf      = trim($cpf ?? '');
$email    = trim($email ?? '');
$endereco = trim($endereco ?? '');
$bairro   = trim($bairro ?? '');
$cidade   = trim($cidade ?? '');
$estado   = strtoupper(trim($estado ?? ''));
$cep      = trim($cep ?? '');

// Validação feita no servidor (a do navegador pode ser ignorada).
$erro = '';
if($nome === '' || mb_strlen($nome) > 150){
    $erro = 'Informe seu nome completo (até 150 caracteres).';
}elseif(!validarCpf($cpf)){
    $erro = 'CPF inválido.';
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150){
    $erro = 'Informe um e-mail válido.';
}elseif($endereco === '' || mb_strlen($endereco) > 200){
    $erro = 'Informe o endereço (até 200 caracteres).';
}elseif($bairro === '' || mb_strlen($bairro) > 100){
    $erro = 'Informe o bairro (até 100 caracteres).';
}elseif($cidade === '' || mb_strlen($cidade) > 100){
    $erro = 'Informe a cidade (até 100 caracteres).';
}elseif(!in_array($estado, ufsValidas(), true)){
    $erro = 'Escolha um estado válido.';
}elseif(strlen(soNumeros($cep)) !== 8){
    $erro = 'CEP inválido.';
}

// Foto opcional: confere tamanho e tipo antes de aceitar.
$extFoto = null;
if($erro === '' && isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE){
    $extensoes = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if($_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 2 * 1024 * 1024){
        $erro = 'A foto não foi enviada. Verifique se tem até 2 MB.';
    }else{
        $tipo = mime_content_type($_FILES['foto']['tmp_name']);
        if(isset($extensoes[$tipo])){
            $extFoto = $extensoes[$tipo];
        }else{
            $erro = 'Formato de foto inválido. Use JPG, PNG ou WEBP.';
        }
    }
}

if($erro === ''){
    $cpf = formatarCpf($cpf);
    $cep = formatarCep($cep);

    // O CPF só é considerado "já cadastrado" se já existir um acesso (login) para ele.
    $conn = conectar($server, $user, $password, $db);
    $stmt = $conn->prepare("SELECT id FROM acesso WHERE cpf = ?");
    $stmt->bind_param("s", $cpf);
    $stmt->execute();
    $linha = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    if($linha){
        $erro = 'Este CPF já está cadastrado.';
    }
}

if($erro !== ''){
    $_SESSION['cadastro_erro']   = $erro;
    $_SESSION['cadastro_antigo'] = [
        'nome' => $nome, 'cpf' => $cpf, 'email' => $email, 'endereco' => $endereco,
        'bairro' => $bairro, 'cidade' => $cidade, 'estado' => $estado, 'cep' => $cep,
    ];
    header('Location: cadastro-dados.php');
    exit;
}

// Guarda a foto numa pasta temporária (nome ligado à sessão); ela só vira a foto
// definitiva do CPF quando o cadastro for concluído na etapa 2.
$fotoPendente = null;
if($extFoto !== null){
    $pasta = 'img/perfil/';
    if(!is_dir($pasta)){ mkdir($pasta, 0755, true); }
    $prefixo = $pasta . 'pendente_' . substr(hash('sha256', session_id()), 0, 24);
    foreach(glob($prefixo . '.*') as $antigo){ unlink($antigo); }
    if(move_uploaded_file($_FILES['foto']['tmp_name'], $prefixo . '.' . $extFoto)){
        $fotoPendente = $prefixo . '.' . $extFoto;
    }
}

// Nada é gravado no banco ainda: usuarios e acesso são gravados juntos na etapa 2.
unset($_SESSION['cadastro_antigo']);
$_SESSION['cadastro_dados'] = [
    'nome'          => $nome,
    'cpf'           => $cpf,
    'email'         => $email,
    'endereco'      => $endereco,
    'bairro'        => $bairro,
    'cidade'        => $cidade,
    'estado'        => $estado,
    'cep'           => $cep,
    'foto_pendente' => $fotoPendente,
];

header('Location: cadastro-acesso.php');
exit;
?>