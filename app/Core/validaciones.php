<?php

function validarEntero($valor, $min = 0) {
    return filter_var($valor, FILTER_VALIDATE_INT, ["options" => ["min_range" => $min]]) !== false;
}

function validarFloat($valor, $min = 0) {
    return filter_var($valor, FILTER_VALIDATE_FLOAT) !== false && $valor >= $min;
}

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validarTexto($texto, $maxLength = 100) {
    return !empty($texto) && strlen($texto) <= $maxLength;
}

function validarFecha($fecha) {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
}

function validarCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>