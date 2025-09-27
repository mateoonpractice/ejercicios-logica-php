<?php
// Función que calcula la frecuencia de cada carácter en una cadena
function frecuenciaCaracteres($texto) {
    $frecuencia = [];
    // Convertimos la cadena a un array de caracteres
    $caracteres = str_split($texto);

    foreach ($caracteres as $char) {
        if (isset($frecuencia[$char])) {
            $frecuencia[$char]++;
        } else {
            $frecuencia[$char] = 1;
        }
    }

    return $frecuencia;
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["texto"])) {
    $texto = $_POST["texto"];
    if (!empty($texto)) {
        $frecuencia = frecuenciaCaracteres($texto);
        // Convertimos el array asociativo en un string legible
        $lineas = [];
        foreach ($frecuencia as $char => $count) {
            $lineas[] = "'$char' => $count";
        }
        $resultado = implode(", ", $lineas);
    } else {
        $resultado = "Por favor ingresa algún texto.";
    }
}
?>

<!-- HTML del componente Frecuencia de Caracteres -->
<div>
    <h2>Frecuencia de Caracteres</h2>
    <form method="post">
        <label for="texto">Ingresa una cadena de texto:</label><br>
        <input type="text" name="texto" id="texto" required>
        <button type="submit">Calcular</button>
    </form>

    <h3>Resultado:</h3>
    <p><?php echo $resultado; ?></p>
</div>
