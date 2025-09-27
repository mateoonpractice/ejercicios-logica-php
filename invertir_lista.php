<?php
// Función que invierte un array
function invertirArray($array) {
    return array_reverse($array);
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numeros"])) {
    // Tomamos el input y lo convertimos en un array de números
    $entrada = $_POST["numeros"];
    // Separamos los números por comas y eliminamos espacios
    $array = array_map('trim', explode(",", $entrada));

    // Validamos que todos sean números
    $todosNumeros = true;
    foreach ($array as $num) {
        if (!is_numeric($num)) {
            $todosNumeros = false;
            break;
        }
    }

    if ($todosNumeros) {
        $invertido = invertirArray($array);
        $resultado = implode(", ", $invertido);
    } else {
        $resultado = "Por favor ingresa solo números separados por comas.";
    }
}
?>

<!-- HTML del componente Lista Invertida -->
<div>
    <h2>Invertir una lista de números</h2>
    <form method="post">
        <label for="numeros">Ingresa números separados por comas:</label><br>
        <input type="text" name="numeros" id="numeros" required>
        <button type="submit">Invertir</button>
    </form>

    <h3>Resultado:</h3>
    <p><?php echo $resultado; ?></p>
</div>
