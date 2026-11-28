<html>
	<head>
        <meta charset="UTF-8">
        <title>Saludo con PHP</title>
		<link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
<body>
	<header>
		<h1>
			Actividad 16 - Concatenaciones
		</h1>
	</header>
	<div class="contenedor">
<?php
    //Cambiar el color de el nombre y la edad con concatenación
	$nombre="Renata";
	$edad	=19;
	echo "Hola <b style='color: pink;'>" .  $nombre . "</b> Que tengas bonito día <br>";
	echo " Tienes <b style='color: blue;'>" . $edad . "</b> años ";
?>
	</div>
	<footer>
		<p>
			Renata Rodríguez Martínez | 189363
		</p>
	</footer>
</body>
</html>
