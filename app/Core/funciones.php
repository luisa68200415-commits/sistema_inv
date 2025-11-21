<?php
function redirigirConMensaje($ruta, $tipo, $mensaje) {
    $_SESSION[$tipo] = $mensaje;
    header("Location: $ruta");
    exit;
}

function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function limpiarEntrada($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}
function guardarImagenSubida($inputName, $destFolder = 'public/uploads', $maxSizeBytes = 5 * 1024 * 1024) {
    // Retorna array: ['success' => bool, 'path' => string|null, 'error' => string|null]
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'path' => null, 'error' => 'No se subió archivo.'];
    }

    $file = $_FILES[$inputName];

    // Errores básicos
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'error' => 'Error al subir el archivo. Código: ' . $file['error']];
    }

    // Valida tamaño
    if ($file['size'] > $maxSizeBytes) {
        return ['success' => false, 'path' => null, 'error' => 'El archivo excede el tamaño máximo permitido.'];
    }

    // Valida tipo MIME (imagen)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!array_key_exists($mime, $allowed)) {
        return ['success' => false, 'path' => null, 'error' => 'Tipo de archivo no permitido. Solo JPG, PNG, GIF, WEBP.'];
    }

    // Asegurar carpeta
    if (!is_dir($destFolder)) {
        if (!mkdir($destFolder, 0755, true)) {
            return ['success' => false, 'path' => null, 'error' => 'No se pudo crear la carpeta de destino.'];
        }
    }

    // Nombre único
    $ext = $allowed[$mime];
    $nombre = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
    $rutaDestino = rtrim($destFolder, '/') . '/' . $nombre;

    // Mover archivo
    if (!move_uploaded_file($file['tmp_name'], $rutaDestino)) {
        return ['success' => false, 'path' => null, 'error' => 'No se pudo mover el archivo al destino.'];
    }

    // Opcional: establecer permisos
    @chmod($rutaDestino, 0644);

    // Devuelve ruta relativa para usar en <img src="...">
    return ['success' => true, 'path' => $rutaDestino, 'error' => null];
}
?>
