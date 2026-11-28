<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: perfil.php');
    exit;
}

$token = $_POST['csrf_excluir'] ?? '';

if (
    empty($_SESSION['csrf_excluir']) ||
    !hash_equals($_SESSION['csrf_excluir'], $token)
) {
    http_response_code(403);
    exit('Solicitação inválida. Atualize a página e tente novamente.');
}

require_once 'banco/cons.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($server, $user, $password, $db, 3307);
$conn->set_charset('utf8mb4');

$login = $_SESSION['usuario'];
$foto = null;

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        'SELECT u.cpf, u.foto
         FROM acesso a
         INNER JOIN usuarios u ON u.cpf = a.cpf
         WHERE a.login = ?
         LIMIT 1
         FOR UPDATE'
    );

    $stmt->bind_param('s', $login);
    $stmt->execute();
    $dados = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$dados) {
        throw new Exception('Conta não encontrada.');
    }

    $cpf = $dados['cpf'];
    $foto = $dados['foto'];

    $stmt = $conn->prepare(
        'DELETE vi FROM venda_itens vi
         INNER JOIN vendas v ON v.id = vi.venda_id
         WHERE v.login = ?'
    );
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare(
        'DELETE FROM vendas WHERE login = ?'
    );
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare(
        'DELETE FROM acesso WHERE login = ?'
    );
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare(
        'DELETE FROM usuarios WHERE cpf = ?'
    );
    $stmt->bind_param('s', $cpf);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

} catch (Throwable $e) {
    $conn->rollback();
    $conn->close();

    error_log('Erro ao excluir conta: ' . $e->getMessage());

    http_response_code(500);
    exit('Não foi possível excluir a conta. Tente novamente.');
}

$conn->close();

if (!empty($foto)) {
    $pastaFotos = realpath(__DIR__ . '/img/perfil');
    $caminhoFoto = realpath(__DIR__ . '/' . $foto);

    if (
        $pastaFotos &&
        $caminhoFoto &&
        strpos($caminhoFoto, $pastaFotos . DIRECTORY_SEPARATOR) === 0 &&
        is_file($caminhoFoto)
    ) {
        unlink($caminhoFoto);
    }
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: index.php?conta=excluida');
exit;