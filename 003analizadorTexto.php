<?php
$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";

// Detectar si estamos en navegador o consola
$br = php_sapi_name() === 'cli' ? "\n" : "<br>";
$hr = php_sapi_name() === 'cli' ? "\n" : "<hr>";

echo "=== ANALIZADOR DE TEXTO ==={$br}{$br}";
echo "Texto original:{$br}$texto{$br}{$br}";

// 1. Convertir el texto a minúsculas
$textoMinusculas = strtolower($texto);
echo "1. Texto en minúsculas:{$br}$textoMinusculas{$br}{$br}";

// 2. Contar cuántas palabras tiene
// Primero limpiamos caracteres especiales y separamos por espacios
$textoLimpio = preg_replace('/[^a-záéíóúñ\s]/i', ' ', $textoMinusculas);
$palabras = explode(' ', $textoLimpio);

// Filtramos palabras vacías
$palabras = array_filter($palabras, function($palabra) {
    return trim($palabra) !== '';
});

$totalPalabras = count($palabras);
echo "2. Total de palabras: $totalPalabras{$br}{$br}";

// 3. Contar cuántas veces aparece cada palabra
$contadorPalabras = array_count_values($palabras);
echo "3. Frecuencia de cada palabra:{$br}";
foreach ($contadorPalabras as $palabra => $cantidad) {
    echo "   '$palabra' => $cantidad veces{$br}";
}
echo "{$br}";

// 4. Mostrar solo las palabras que aparecen más de una vez
echo "4. Palabras que aparecen más de una vez:{$br}";
$palabrasRepetidas = array_filter($contadorPalabras, function($cantidad) {
    return $cantidad > 1;
});

if (empty($palabrasRepetidas)) {
    echo "   No hay palabras repetidas.{$br}";
} else {
    foreach ($palabrasRepetidas as $palabra => $cantidad) {
        echo "   '$palabra' => $cantidad veces{$br}";
    }
}
echo "{$br}";

// 5. Mostrar la palabra más repetida
if (!empty($contadorPalabras)) {
    $maxRepeticiones = max($contadorPalabras);
    $palabraMasRepetida = array_search($maxRepeticiones, $contadorPalabras);
    echo "5. Palabra más repetida: '$palabraMasRepetida' ($maxRepeticiones veces){$br}{$br}";
}

// 6. Ignorar palabras de menos de 3 letras
echo "6. Análisis ignorando palabras de menos de 3 letras:{$br}";
$palabrasFiltradas = array_filter($palabras, function($palabra) {
    return strlen(trim($palabra)) >= 3;
});

$contadorFiltrado = array_count_values($palabrasFiltradas);

echo "   Total de palabras (>=3 letras): " . count($palabrasFiltradas) . "{$br}";
echo "   Frecuencia de palabras (>=3 letras):{$br}";
foreach ($contadorFiltrado as $palabra => $cantidad) {
    echo "      '$palabra' => $cantidad veces{$br}";
}

// Palabras repetidas (>=3 letras)
$palabrasRepetidasFiltradas = array_filter($contadorFiltrado, function($cantidad) {
    return $cantidad > 1;
});

echo "{$br}   Palabras repetidas (>=3 letras):{$br}";
if (empty($palabrasRepetidasFiltradas)) {
    echo "      No hay palabras repetidas de 3 o más letras.{$br}";
} else {
    foreach ($palabrasRepetidasFiltradas as $palabra => $cantidad) {
        echo "      '$palabra' => $cantidad veces{$br}";
    }
}

// Palabra más repetida (>=3 letras)
if (!empty($contadorFiltrado)) {
    $maxRepeticionesFiltrado = max($contadorFiltrado);
    $palabraMasRepetidaFiltrada = array_search($maxRepeticionesFiltrado, $contadorFiltrado);
    echo "{$br}   Palabra más repetida (>=3 letras): '$palabraMasRepetidaFiltrada' ($maxRepeticionesFiltrado veces){$br}";
}
?>
