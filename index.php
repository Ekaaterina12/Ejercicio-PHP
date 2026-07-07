
<?php

$mivariable = "adios";
$num1 = 2;
$num2 = 6;
$resultado = $num1 * $num2;

//concatenaciones

$nombre = "Ekaterina";
$apellido = "Goncharova";
$nombreCompleto = $nombre ." ". $apellido;

//siempre tienes que poner " y no uno de estos porque no siempre nos coge 
$texto = "Hola me llamo $nombre $apellido, y soy vuestra profe.";

$boton = '<a href="#" class="boton">Botón</a>';




define("IVA", 21);

CONST iva2 = 10;

//incrementales
$contador = 10;
$contador++;

//condicionales

if($contador >= 5){
    $mensaje = "Es igual o mayor que 5";
}else{
    $mensaje = "Es menor que 5";
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .boton{
           background-color: red;
           color: white;
           padding: 1rem 3rem;
           border-radius: 15px
        }
    </style>
</head>
<body>

    <h1> <?php echo $nombreCompleto ?></h1>

    <p>Resultado: <?= $resultado ?></p>
    <p>Muy buenas: <?= $texto ?></p>

    <p><?= $boton ?></p>
    <p><?= IVA ?></p>

    <p><?= $mensaje ?></p>

    
    
</body>
</html>