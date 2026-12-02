<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/lib/PHPMailer/Exception.php';
require_once __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/lib/PHPMailer/SMTP.php';

// Lê usuário e senha do SMTP de um arquivo FORA do htdocs
function carregarConfigEmail() {
    $candidatos = ['C:/xampp/config/smtp.php', __DIR__ . '/../config/smtp.php'];
    foreach ($candidatos as $arquivo) {
        if (is_file($arquivo)) {
            $config = require $arquivo;
            if (is_array($config) && !empty($config['usuario']) && !empty($config['senha'])) {
                return $config;
            }
        }
    }
    return null;
}

// Envia um e-mail pelo Gmail (SMTP, porta 587, STARTTLS). Devolve true/false.
// Nunca derruba a página: se falhar, registra no log e devolve false.
function enviarEmail($para, $nomePara, $assunto, $html, $texto) {
    if (!filter_var($para, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $config = carregarConfigEmail();
    if ($config === null) {
        error_log('E-mail não enviado: arquivo de configuração SMTP não encontrado.');
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['usuario'];
        $mail->Password   = $config['senha'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->Timeout    = 15;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['usuario'], 'Labirinto Literário');
        $mail->addAddress($para, $nomePara);
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $html;
        $mail->AltBody = $texto;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erro PHPMailer: ' . $mail->ErrorInfo);
        return false;
    } catch (\Throwable $e) {
        error_log('Erro ao enviar e-mail: ' . $e->getMessage());
        return false;
    }
}

function moedaBR($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// E-mail de boas-vindas, enviado quando o cadastro é concluído.
function emailBoasVindas($email, $nome) {
    $n = htmlspecialchars($nome);
    $html = '<div style="font-family:Arial,sans-serif;color:#0a1a2f">'
          . '<h2>Bem-vindo(a) ao Labirinto Literário, ' . $n . '!</h2>'
          . '<p>Seu cadastro foi concluído com sucesso. Agora é só entrar com o seu login e escolher o próximo livro.</p>'
          . '</div>';
    $texto = "Bem-vindo(a) ao Labirinto Literário, $nome!\nSeu cadastro foi concluído com sucesso.";
    return enviarEmail($email, $nome, 'Cadastro concluído - Labirinto Literário', $html, $texto);
}

// E-mail de confirmação do pedido, com os itens e o total.
function emailPedido($email, $nome, $numero, $itens, $total, $pagamento) {
    $n = htmlspecialchars($nome);
    $linhasHtml  = '';
    $linhasTexto = '';
    foreach ($itens as $it) {
        $sub = $it['preco'] * $it['qtd'];
        $linhasHtml .= '<tr><td style="padding:4px 12px 4px 0">' . htmlspecialchars($it['titulo'])
                     . ' <small>(' . htmlspecialchars($it['autor']) . ')</small> × ' . (int) $it['qtd']
                     . '</td><td style="padding:4px 0;text-align:right">' . moedaBR($sub) . '</td></tr>';
        $linhasTexto .= '- ' . $it['titulo'] . ' (' . $it['autor'] . ') x ' . (int) $it['qtd'] . ': ' . moedaBR($sub) . "\n";
    }
    $html = '<div style="font-family:Arial,sans-serif;color:#0a1a2f">'
          . '<h2>Compra confirmada!</h2>'
          . '<p>Obrigado pela sua compra, ' . $n . '. Pedido <strong>' . htmlspecialchars($numero) . '</strong>.</p>'
          . '<table style="border-collapse:collapse">' . $linhasHtml . '</table>'
          . '<p><strong>Total: ' . moedaBR($total) . '</strong><br>Forma de pagamento: ' . htmlspecialchars($pagamento) . '</p>'
          . '</div>';
    $texto = "Compra confirmada!\nObrigado pela sua compra, $nome. Pedido $numero.\n\n"
           . $linhasTexto . "\nTotal: " . moedaBR($total) . "\nForma de pagamento: $pagamento";
    return enviarEmail($email, $nome, 'Pedido ' . $numero . ' confirmado - Labirinto Literário', $html, $texto);
}

// E-mail de aviso, enviado quando a senha da conta é alterada. Não leva a senha, só o aviso.
function emailSenhaAlterada($email, $nome) {
    $n = htmlspecialchars($nome);
    $data = date('d/m/Y');
    $hora = date('H:i');
    $html = '<div style="font-family:Arial,sans-serif;color:#0a1a2f">'
          . '<h2>Sua senha foi alterada</h2>'
          . '<p>Olá, ' . $n . '. A senha da sua conta no Labirinto Literário foi alterada em <strong>' . $data . '</strong> às <strong>' . $hora . '</strong>.</p>'
          . '<p>Se foi você, não precisa fazer mais nada.</p>'
          . '<p><strong>Não reconhece essa alteração?</strong> Responda este e-mail para falar com a loja o quanto antes.</p>'
          . '</div>';
    $texto = "Sua senha foi alterada\nOlá, $nome. A senha da sua conta no Labirinto Literário foi alterada em $data às $hora.\n"
           . "Se foi você, não precisa fazer mais nada.\n"
           . "Não reconhece essa alteração? Responda este e-mail para falar com a loja o quanto antes.";
    return enviarEmail($email, $nome, 'Sua senha foi alterada - Labirinto Literário', $html, $texto);
}
?>
