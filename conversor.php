<?php
$resultado = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temperatura = $_POST["temperatura"];
    $conversion = $_POST["conversion"];

    // Validación: verificar que el valor ingresado sea un número decimal o entero
    if (!is_numeric($temperatura)) {
        $error = "debe ingresar un número válido (puede ser decimal).";
    } else {
        // Si la validación es correcta, hacer la conversión
        if ($conversion == "CtoF") {
            $resultado = ($temperatura * 9 / 5) + 32;
            $resultado = "$temperatura °C equivalen a $resultado °F";
        } elseif ($conversion == "FtoC") {
            $resultado = ($temperatura - 32) * 5 / 9;
            $resultado = "$temperatura °F equivalen a $resultado °C";
        } else {
            $error = "Al menos seleccione un tipo para convertirn.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Temperaturas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Conversor de Temperaturas</h2>
    <form method="post">
        <label for="temperatura">Ingrese la temperatura:</label>
        <input type="text" name="temperatura" id="temperatura" required>
        <br><br>

        <label>Seleccione la conversión:</label><br>
        <input type="radio" name="conversion" value="CtoF"> Celsius ➝ Fahrenheit <br>
        <input type="radio" name="conversion" value="FtoC"> Fahrenheit ➝ Celsius <br><br>

        <button type="submit" value="Convertir">Convertir</button>
    </form>

    <br>
    <?php
    if ($error) {
        echo "<p style='color:red;'>$error</p>";
    }
    if ($resultado) {
        echo "<p style='color:green;'>$resultado</p>";
    }
    ?>
</body>
</html>
