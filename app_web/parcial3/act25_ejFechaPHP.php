<html>
    <head>
        <title>
            Fecha en PHP
        </title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    <body>
        <header>
            <h1>Actividad 25 - Fecha en PHP</h1>
        </header>

        <div class="contenedor">

        <?php
            $dia=date("d");
            if ($dia<=10)
                {     echo "sitio activo";  }
            else
                {    echo "sitio fuera de servicio";  }
        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>