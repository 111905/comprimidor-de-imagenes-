<?php
// Aumentar límites para archivos grandes
ini_set('upload_max_filesize', '1000M');
ini_set('post_max_size', '1000M');
ini_set('max_execution_time', '600');
ini_set('max_input_time', '600');
ini_set('max_file_uploads', '200');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["imagenes"])) {
    $archivos = $_FILES["imagenes"];
    $total = count($archivos["name"]);
    $rutaDestino = "img/ss/";

    if (!file_exists($rutaDestino)) {
        mkdir($rutaDestino, 0777, true);
    }

    for ($i = 0; $i < $total; $i++) {
        $rutaTemporal = $archivos["tmp_name"][$i];
        $nombreOriginal = pathinfo($archivos["name"][$i], PATHINFO_FILENAME);
        $rutaSalida = $rutaDestino . $nombreOriginal . ".jpg";

        comprimirImagen($rutaTemporal, $rutaSalida);
    }

    echo json_encode(["success" => true, "procesadas" => $total]);
}

function comprimirImagen($rutaEntrada, $rutaSalida, $tamanoMaxKB = 150, $anchoMax = 1200) {
    $info = getimagesize($rutaEntrada);
    if ($info === false) return;

    $tipo = $info["mime"];
    list($anchoOriginal, $altoOriginal) = $info;

    switch ($tipo) {
        case "image/jpeg":
            $imagen = imagecreatefromjpeg($rutaEntrada);
            break;
        case "image/png":
            $imagen = imagecreatefrompng($rutaEntrada);
            imagepalettetotruecolor($imagen);
            imagealphablending($imagen, true);
            imagesavealpha($imagen, true);
            break;
        case "image/gif":
            $imagen = imagecreatefromgif($rutaEntrada);
            break;
        default:
            return;
    }

    if ($anchoOriginal > $anchoMax) {
        $nuevoAlto = ($anchoMax * $altoOriginal) / $anchoOriginal;
        $imagenRedimensionada = imagecreatetruecolor($anchoMax, $nuevoAlto);
        imagecopyresampled($imagenRedimensionada, $imagen, 0, 0, 0, 0, $anchoMax, $nuevoAlto, $anchoOriginal, $altoOriginal);
        imagedestroy($imagen);
        $imagen = $imagenRedimensionada;
    }

    $calidad = 90;
    do {
        imagejpeg($imagen, $rutaSalida, $calidad);
        clearstatcache();
        $tamanoArchivo = filesize($rutaSalida) / 1024;
        $calidad -= 5;
    } while ($tamanoArchivo > $tamanoMaxKB && $calidad > 10);

    imagedestroy($imagen);
}
?>
