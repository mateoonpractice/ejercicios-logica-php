<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>PHP - Control y Funciones</title>
</head>
<body>
     <!-- Header con estilo Bootstrap -->
     <header class="bg-primary text-white py-5 mb-5">
          <div class="container text-center">
               <h1 class="display-4 mb-3">Actividad 3</h1>
               <h2 class="h4 mb-3">Ejercicios de Lógica con Estructuras de Datos en PHP</h2>
               <p class="lead">Desarrollado por <strong>Mateo Lopez</strong></p>
          </div>
     </header>

     <!-- Contenido principal -->
     <main class="container">
          <!-- Ejercicio Frecuencia de Caracteres -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
                              <?php
                              // Función que calcula la frecuencia de cada carácter en una cadena
                              function frecuenciaCaracteres($texto) {
                                  $frecuencia = [];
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

                              $resultado_freq = "";
                              if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["texto_freq"])) {
                                  $texto = $_POST["texto_freq"];
                                  if (!empty($texto)) {
                                      $frecuencia = frecuenciaCaracteres($texto);
                                      $lineas = [];
                                      foreach ($frecuencia as $char => $count) {
                                          $lineas[] = "'$char' => $count";
                                      }
                                      $resultado_freq = implode(", ", $lineas);
                                  } else {
                                      $resultado_freq = "Por favor ingresa algún texto.";
                                  }
                              }
                              ?>
                              <div class="text-center mb-4">
                                   <h2 class="card-title text-primary"><i class="fas fa-chart-bar mr-2"></i>Frecuencia de Caracteres</h2>
                                   <p class="text-muted">Calcula cuántas veces aparece cada carácter en un texto</p>
                              </div>
                              <form method="post" class="mb-4">
                                   <div class="form-group">
                                        <label for="texto_freq" class="font-weight-bold">Ingresa una cadena de texto:</label>
                                        <input type="text" name="texto_freq" id="texto_freq" class="form-control" placeholder="Ejemplo: Hola mundo" required>
                                   </div>
                                   <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                             <i class="fas fa-calculator mr-2"></i>Calcular Frecuencia
                                        </button>
                                   </div>
                              </form>
                              <?php if (!empty($resultado_freq)): ?>
                                   <div class="alert alert-success">
                                        <h5><i class="fas fa-check-circle mr-2"></i>Resultado:</h5>
                                        <p class="mb-0"><strong><?php echo htmlspecialchars($resultado_freq); ?></strong></p>
                                   </div>
                              <?php endif; ?>
                         </div>
                    </div>
               </div>
          </section>

          <!-- Ejercicio Generar Pirámide -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
                              <?php
                              // Función que genera una pirámide de asteriscos
                              function generarPiramide($altura) {
                                  $piramide = "";
                                  for ($i = 1; $i <= $altura; $i++) {
                                      for ($j = $altura - $i; $j > 0; $j--) {
                                          $piramide .= "&nbsp;&nbsp;";
                                      }
                                      for ($k = 1; $k <= $i; $k++) {
                                          $piramide .= "* ";
                                      }
                                      $piramide .= "<br>";
                                  }
                                  return $piramide;
                              }

                              $resultado_piramide = "";
                              if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["altura"])) {
                                  $altura = $_POST["altura"];
                                  if (is_numeric($altura) && $altura > 0 && $altura <= 20) {
                                      $resultado_piramide = generarPiramide($altura);
                                  } else {
                                      $resultado_piramide = "Por favor ingresa un número válido entre 1 y 20.";
                                  }
                              }
                              ?>
                              <div class="text-center mb-4">
                                   <h2 class="card-title text-success"><i class="fas fa-mountain mr-2"></i>Generar Pirámide</h2>
                                   <p class="text-muted">Genera una pirámide de asteriscos con la altura especificada</p>
                              </div>
                              <form method="post" class="mb-4">
                                   <div class="form-group">
                                        <label for="altura" class="font-weight-bold">Ingresa la altura de la pirámide (1-20):</label>
                                        <input type="number" name="altura" id="altura" min="1" max="20" class="form-control" placeholder="Ejemplo: 5" required>
                                   </div>
                                   <div class="text-center">
                                        <button type="submit" class="btn btn-success btn-lg">
                                             <i class="fas fa-play mr-2"></i>Generar Pirámide
                                        </button>
                                   </div>
                              </form>
                              <?php if (!empty($resultado_piramide)): ?>
                                   <div class="alert alert-info">
                                        <h5><i class="fas fa-check-circle mr-2"></i>Resultado:</h5>
                                        <div style="font-family: monospace; line-height: 1.2; text-align: center; background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                                             <?php echo $resultado_piramide; ?>
                                        </div>
                                   </div>
                              <?php endif; ?>
                         </div>
                    </div>
               </div>
          </section>

          <!-- Ejercicio Invertir Lista -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
                              <?php
                              // Función que invierte un array
                              function invertirArray($array) {
                                  return array_reverse($array);
                              }

                              $resultado_invertir = "";
                              if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numeros_invertir"])) {
                                  $entrada = $_POST["numeros_invertir"];
                                  $array = array_map('trim', explode(",", $entrada));
                                  
                                  $todosNumeros = true;
                                  foreach ($array as $num) {
                                      if (!is_numeric($num)) {
                                          $todosNumeros = false;
                                          break;
                                      }
                                  }

                                  if ($todosNumeros) {
                                      $invertido = invertirArray($array);
                                      $resultado_invertir = implode(", ", $invertido);
                                  } else {
                                      $resultado_invertir = "Por favor ingresa solo números separados por comas.";
                                  }
                              }
                              ?>
                              <div class="text-center mb-4">
                                   <h2 class="card-title text-warning"><i class="fas fa-exchange-alt mr-2"></i>Invertir Lista de Números</h2>
                                   <p class="text-muted">Invierte el orden de una lista de números</p>
                              </div>
                              <form method="post" class="mb-4">
                                   <div class="form-group">
                                        <label for="numeros_invertir" class="font-weight-bold">Ingresa números separados por comas:</label>
                                        <input type="text" name="numeros_invertir" id="numeros_invertir" class="form-control" placeholder="Ejemplo: 1, 2, 3, 4, 5" required>
                                   </div>
                                   <div class="text-center">
                                        <button type="submit" class="btn btn-warning btn-lg">
                                             <i class="fas fa-sync-alt mr-2"></i>Invertir Lista
                                        </button>
                                   </div>
                              </form>
                              <?php if (!empty($resultado_invertir)): ?>
                                   <div class="alert alert-warning">
                                        <h5><i class="fas fa-check-circle mr-2"></i>Resultado:</h5>
                                        <p class="mb-0"><strong><?php echo htmlspecialchars($resultado_invertir); ?></strong></p>
                                   </div>
                              <?php endif; ?>
                         </div>
                    </div>
               </div>
          </section>

          <!-- Ejercicio Suma de Números Pares -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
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

                              $resultado_suma = "";
                              if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numeros_suma"])) {
                                  $entrada = $_POST["numeros_suma"];
                                  $array = array_map('trim', explode(",", $entrada));

                                  $todosNumeros = true;
                                  foreach ($array as $num) {
                                      if (!is_numeric($num)) {
                                          $todosNumeros = false;
                                          break;
                                      }
                                  }

                                  if ($todosNumeros) {
                                      $suma = sumaNumerosPares($array);
                                      $resultado_suma = "La suma de los números pares es: " . $suma;
                                  } else {
                                      $resultado_suma = "Por favor ingresa solo números separados por comas.";
                                  }
                              }
                              ?>
                              <div class="text-center mb-4">
                                   <h2 class="card-title text-danger"><i class="fas fa-plus-circle mr-2"></i>Suma de Números Pares</h2>
                                   <p class="text-muted">Calcula la suma de todos los números pares en una lista</p>
                              </div>
                              <form method="post" class="mb-4">
                                   <div class="form-group">
                                        <label for="numeros_suma" class="font-weight-bold">Ingresa números separados por comas:</label>
                                        <input type="text" name="numeros_suma" id="numeros_suma" class="form-control" placeholder="Ejemplo: 1, 2, 3, 4, 5, 6" required>
                                   </div>
                                   <div class="text-center">
                                        <button type="submit" class="btn btn-danger btn-lg">
                                             <i class="fas fa-calculator mr-2"></i>Calcular Suma
                                        </button>
                                   </div>
                              </form>
                              <?php if (!empty($resultado_suma)): ?>
                                   <div class="alert alert-danger">
                                        <h5><i class="fas fa-check-circle mr-2"></i>Resultado:</h5>
                                        <p class="mb-0"><strong><?php echo htmlspecialchars($resultado_suma); ?></strong></p>
                                   </div>
                              <?php endif; ?>
                         </div>
                    </div>
               </div>
          </section>
     </main>

</body>
</html>