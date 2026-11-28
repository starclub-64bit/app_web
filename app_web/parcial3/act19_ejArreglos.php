<html>
    <head>
        <title>Saludo con PHP</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    <body>
        <header>
            <h1>Actividad 19 - Arreglos en PHP</h1>
        </header>
        <div class="contenedor">
        <?php
            $dia = array("domingo","lunes","martes","miercoles",
            "jueves","viernes","sábado");
            $dia_numero =date("w");
            echo "Hoy es $dia[$dia_numero]";
            
        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>