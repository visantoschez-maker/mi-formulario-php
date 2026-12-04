<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creación </title>
</head>

<body>

    <h1>Has introducido los siguientes datos en el formulario</h1>

    <?php

    //Leemos los datos del formulario:
        
    $nombre = $_POST["nombre"];
    $password = $_POST["password"];
    $edad = $_POST["edad"];
    $educacion = $_POST["educacion"];
    $idiomas = $_POST["idiomas"];
    $nacionalidad = $_POST["nacionalidad"];
    $email = $_POST["email"];
    $sitioweb = $_POST["sitioweb"];

	$usuarios = [
    ["nombre" => "Carlos", "edad" => 20],
    ["nombre" => "María", "edad" => 17],
    ["nombre" => "Víctor", "edad" => 20]
	];

	foreach ($usuarios as $usuario) {
    	echo $usuario["nombre"] . " - " . $usuario["edad"] . "<br>";
	}
	
    function sumar ($edad){
	    $result = $edad + 1;
	    return $result;
    }

    echo "Se creará el usuario $nombre $password $educacion $nacionalidad $email $sitioweb" . "<br>";

    echo "el año que viene tendras" . sumar ($edad). "<br>";
    
    echo "Idiomas: ";
    echo "<ul>";
    foreach ($idiomas as $idioma) {
        echo "<li>" . $idioma . "</li>";
    }
    echo "</ul>";
    ?>

	<?php
	function comprobarMayorEdad($edad) {
    if ($edad >= 18) {
        return "Eres mayor de edad";
    } else {
        return "Eres menor de edad";
    }
	}

	echo comprobarMayorEdad($edad) . "<br>";
	?>
	
</body>

</html>
