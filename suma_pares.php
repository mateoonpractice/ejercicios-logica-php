<?php
// Función que suma todos los números pares de un array
function sumaNumerosPares($array) {
    $suma = 0;
    foreach ($array as $num) {
        if (is_numeric($num) && $num % 2 == 0) {
            $suma += $num;
        }
    }
    return $suma;
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numeros"])) {
    // Tomamos el input y lo convertimos en un array
    $entrada = $_POST["numeros"];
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
        $resultado = "La suma de los números pares es: " . sumaNumerosPares($array);
    } else {
        $resultado = "Por favor ingresa solo números separados por comas.";
    }
}
?>

<!-- HTML del componente Suma de Números Pares -->
<div>
    <h2>Suma de Números Pares</h2>
    <form method="post">
        <label for="numeros">Ingresa números separados por comas:</label><br>
        <input type="text" name="numeros" id="numeros" required>
        <button type="submit">Calcular</button>
    </form>

    <h3>Resultado:</h3>
    <p><?php echo $resultado; ?></p>
</div>
