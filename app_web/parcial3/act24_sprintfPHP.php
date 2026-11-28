<html>
    <head>
        <title>Sprintf</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    <body>
        <header><h1>Actividad 24 - Sprintf</h1></header>
        <div class="contenedor">
        <?php
        $num=26.3482837823781;
        $num2=15.249;
        $decimales=sprintf("%.4f",$num);
        $decimales2=sprintf("%01.2f",$num2);
        echo "El numero es: $decimales <br>";
        echo "El numero es: $decimales2 <br>";
        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>