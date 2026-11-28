<?php
session_start();
date_default_timezone_set('America/Bahia');
include "banco/cons.php";
require_once "banco/DLL.php";
require_once "funcoes.php";
require_once "enviar-email.php";
// EXTR_SKIP: não deixa um campo do formulário sobrescrever $server, $user, $password, $db etc.
extract($_POST, EXTR_SKIP);

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
// Itens à venda que não estão na tabela livros (o preço é definido aqui, no servidor).
$itens_fora_do_catalogo = [
    'Um Cardo-Azul (Físico)' => [
        'autor'     => 'Helaine Araújo',
        'preco'     => 120.00,
        'categoria' => 'Romance Fantasia',
    ],
];

if (isset($B1)) {
    $carrinho = json_decode($carrinho_json ?? '', true);
    if (empty($carrinho) || !is_array($carrinho)) {
        header('Location: confirmar-compra.php');
        exit;
    }

    $conn = conectar($server, $user, $password, $db);

    $pagamento = 'Não informado';
    if (isset($forma_pagamento)) $pagamento = $forma_pagamento;
    // Monta a lista de itens usando título, autor, categoria e PREÇO vindos do banco,
    // e não os que vieram do navegador (o carrinho fica no sessionStorage e pode ser editado).
    $itens = [];
    $total = 0;

    foreach ($carrinho as $item) {
        $qtd = 1;
        if (isset($item['qtd'])) $qtd = (int) $item['qtd'];
        if ($qtd < 1) $qtd = 1;
        if ($qtd > 99) $qtd = 99;

        $livro = null;

        if (!empty($item['id'])) {
            $id_livro = (int) $item['id'];
            $stmt = $conn->prepare("SELECT id, titulo, autor, preco, categoria FROM livros WHERE id = ?");
            $stmt->bind_param("i", $id_livro);
            $stmt->execute();
            $livro = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        } elseif (isset($item['titulo'])) {
            // carrinho antigo, sem id: procura pelo título
            $titulo_busca = (string) $item['titulo'];
            if (isset($itens_fora_do_catalogo[$titulo_busca])) {
                $extra = $itens_fora_do_catalogo[$titulo_busca];
                $livro = [
                    'id'        => null,
                    'titulo'    => $titulo_busca,
                    'autor'     => $extra['autor'],
                    'preco'     => $extra['preco'],
                    'categoria' => $extra['categoria'],
                ];
            } else {
                $stmt = $conn->prepare("SELECT id, titulo, autor, preco, categoria FROM livros WHERE titulo = ? LIMIT 1");
                $stmt->bind_param("s", $titulo_busca);
                $stmt->execute();
                $livro = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            }
        }

        if (!$livro) {
            $conn->close();
            header('Location: confirmar-compra.php');
            exit;
        }

        $preco_num = is_float($livro['preco']) ? $livro['preco'] : precoParaFloat($livro['preco']);

        $itens[] = [
            'livro_id'  => $livro['id'] === null ? null : (int) $livro['id'],
            'titulo'    => $livro['titulo'],
            'autor'     => $livro['autor'],
            'preco'     => $preco_num,
            'qtd'       => $qtd,
            'categoria' => $livro['categoria'],
        ];
        $total += $preco_num * $qtd;
    }

    $numero = date('YmdHis') . rand(100, 999);
    $login  = $_SESSION['usuario'];
    $nome   = $login;
    if (isset($_SESSION['usuario_nome'])) $nome = $_SESSION['usuario_nome'];
    $data_hora = date('Y-m-d H:i:s');

    // Uma conexão só: se algo falhar, a venda inteira é desfeita (sem venda sem itens).
    try {
        $conn->begin_transaction();

        $stmt = $conn->prepare("INSERT INTO vendas (numero_venda, login, nome, data_hora, forma_pagamento, total) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssd", $numero, $login, $nome, $data_hora, $pagamento, $total);
        $stmt->execute();
        $venda_id = $conn->insert_id;
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO venda_itens (venda_id, livro_id, titulo, autor, preco, quantidade, categoria) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($itens as $it) {
            $stmt->bind_param("iissdis", $venda_id, $it['livro_id'], $it['titulo'], $it['autor'], $it['preco'], $it['qtd'], $it['categoria']);
            $stmt->execute();
        }
        $stmt->close();

        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        $conn->close();
        error_log('Erro ao salvar venda: ' . $e->getMessage());
        header('Location: erro.php?motivo=generico');
        exit;
    }

    // E-mail de confirmação do pedido. Se falhar, a compra continua valendo.
    $stmt = $conn->prepare("SELECT u.email FROM acesso a JOIN usuarios u ON u.cpf = a.cpf WHERE a.login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $dest = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    $status_email = 'sem_email';
    $email_destino = '';
    if ($dest && !empty($dest['email'])) {
        $email_destino = $dest['email'];
        $status_email = 'falha';
        if (emailPedido($email_destino, $nome, $numero, $itens, $total, $pagamento)) {
            $status_email = 'enviado';
        }
    }
    $_SESSION['email_pedido'] = ['status' => $status_email, 'email' => $email_destino];

    header("Location: sucesso.php?num=$numero");
    exit;
} else {
    header('Location: confirmar-compra.php');
    exit;
}
