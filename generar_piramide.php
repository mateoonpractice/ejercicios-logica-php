<?php
// Función que genera una pirámide de asteriscos
function generarPiramide($altura) {
    $piramide = "";
    
    for ($i = 1; $i <= $altura; $i++) {
        // Añadir espacios para centrar la pirámide
        for ($j = $altura - $i; $j > 0; $j--) {
            $piramide .= "&nbsp;&nbsp;";
        }
        
        // Añadir asteriscos
        for ($k = 1; $k <= $i; $k++) {
            $piramide .= "* ";
        }
        
        $piramide .= "<br>";
    }
    
    return $piramide;
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["altura"])) {
    $altura = $_POST["altura"];
    if (is_numeric($altura) && $altura > 0 && $altura <= 20) {
        $resultado = generarPiramide($altura);
    } else {
        $resultado = "Por favor ingresa un número válido entre 1 y 20.";
    }
}
?>

<!-- HTML del componente Generar Pirámide -->
<div>
    <h2>Generar Pirámide</h2>
    <form method="post">
        <label for="altura">Ingresa la altura de la pirámide (1-20):</label><br>
        <input type="number" name="altura" id="altura" min="1" max="20" required>
        <button type="submit">Generar</button>
    </form>

    <h3>Resultado:</h3>
    <div style="font-family: monospace; line-height: 1.2;"><?php echo $resultado; ?></div>
</div>
