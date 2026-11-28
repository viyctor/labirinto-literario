<?php
function precoParaFloat($preco) {
    $limpo = str_replace(['R$ ', '.', ','], ['', '', '.'], $preco);
    return (float) $limpo;
}
function usuarioAutenticado() {
    return isset($_SESSION['usuario']);
}
function garantirDiretorio($caminho) {
    if (!is_dir($caminho)) {
        mkdir($caminho, 0755, true);
    }
}

function ufsValidas() {
    return ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
}
function soNumeros($texto) {
    return preg_replace('/\D/', '', (string) $texto);
}
// Confere o tamanho e os dois dígitos verificadores do CPF.
function validarCpf($cpf) {
    $n = soNumeros($cpf);
    if (strlen($n) !== 11 || preg_match('/^(\d)\1{10}$/', $n)) return false;
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($i = 0; $i < $t; $i++) {
            $soma += $n[$i] * (($t + 1) - $i);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ((int) $n[$t] !== $digito) return false;
    }
    return true;
}
function formatarCpf($cpf) {
    $n = soNumeros($cpf);
    return substr($n, 0, 3) . '.' . substr($n, 3, 3) . '.' . substr($n, 6, 3) . '-' . substr($n, 9, 2);
}
function formatarCep($cep) {
    $n = soNumeros($cep);
    return substr($n, 0, 5) . '-' . substr($n, 5, 3);
}
