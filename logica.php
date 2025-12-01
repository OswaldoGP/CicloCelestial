<?php


$anio = $_POST['anio'];
// echo($anio);

function obtenrCiclo($anio){
    $resta = $anio - 4;
    $division = $resta % 10;
    $elemento = "";

    if($division <= 1){
        $elemento = "🌳 Madera 🌳";
    } else if($division <= 3){
        $elemento = "🔥 Fuego 🔥";
    } else if($division <= 5){
        $elemento = "⛰️ Tierra ⛰️";
    } else if($division <= 7){
        $elemento = "⚔️ Metal ⚔️";
    } else if($division <= 9){
        $elemento = "💧 Agua 💧";
        
    } else {
        $elemento = "invalido";
    }
        return $elemento;

}
$resultado = obtenrCiclo($anio);

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Ciclo Celestial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex justify-content-center align-items-center" style="min-height:100vh;">

<div class="text-center p-4 border rounded shadow bg-secondary">
    <h2>Tu elemento es:</h2>
    <h1><?php echo $resultado; ?></h1>
    <a href="index.php" class="btn btn-light mt-3">Volver</a>
</div>

</body>
</html>
