<html>
	<head>
        <meta charset="UTF-8">
        <title>Saludo con PHP</title>
		<link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
<body>
<?php
    //Cambiar el color de el nombre y la edad con concatenación
	$nombre="Renata";
	$edad	=19;
	echo "Hola <b style='color: pink;'>" .  $nombre . "</b> Que tengas bonito día <br>";
	echo " Tienes <b style='color: blue;'>" . $edad . "</b> años ";
?>
</body>
</html>
