<html>
    <head>
        <title>Redondeo de Números</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    <body>
        <header><h1>Actividad 23 - Redondeo de Números</h1></header>
        <div class="contenedor">
        <?php
        $num=15.249;
        $decimales=sprintf("%01.2f",$num);
        echo "El numero es: $decimales <br>";
        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>