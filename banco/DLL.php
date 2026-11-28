<?php
// Faz o mysqli lançar exceções em vez de imprimir o erro do MySQL na tela.
mysqli_report(MYSQLI_REPORT_STRICT);

// Qualquer erro de banco que não for tratado aparece como mensagem genérica (o detalhe vai para o log).
set_exception_handler(function ($e) {
    error_log('Erro não tratado: ' . $e->getMessage());
    http_response_code(500);
    echo 'Ocorreu um erro. Tente novamente em instantes.';
});

// Abre a conexão com o banco. Se falhar, registra no log e mostra mensagem genérica.
function conectar($server, $user, $password, $db)
{
    try {
        $conn = new mysqli($server, $user, $password, $db, $GLOBALS['port'] ?? 3306);
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $e) {
        error_log('Falha de conexão: ' . $e->getMessage());
        http_response_code(500);
        echo 'Não foi possível conectar ao banco de dados.';
        exit();
    }
}

// Executa uma consulta simples (sem dados digitados pelo usuário) e devolve o resultado.
function banco($server, $user, $password, $db, $consulta)
{
    $conn = conectar($server, $user, $password, $db);
    try {
        $resultado = $conn->query($consulta);
    } catch (mysqli_sql_exception $e) {
        error_log('Falha na consulta: ' . $e->getMessage());
        http_response_code(500);
        echo 'Não foi possível consultar o banco de dados.';
        exit();
    }
    $conn->close();
    return $resultado;
}
?>