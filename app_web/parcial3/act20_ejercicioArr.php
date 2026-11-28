<html>
    <head>
        <title>Saludo con PHP</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    <body>
        <header>
            <h1>Actividad 20 - Date en PHP</h1>
        </header>
        <div class="contenedor">
        <?php
            $dia = array("domingo","lunes","martes","miercoles","jueves","viernes","sábado");
            $dia_numero =date("w");
            echo "Hoy es $dia[$dia_numero]";

            $mes = array("", "enero","febrero","marzo","abril", "mayo","junio","julio","agosto", "septiembre","octubre","noviembre","diciembre");
            $mes_numero =date("n");
            echo ", estamos en $mes[$mes_numero]";
        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>