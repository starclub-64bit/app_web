<!DOCTYPE html>
<html>
    <head>
        <title>
            Ejemplos de Arreglos
        </title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    
    <body>
        <header>
            <h1>
                Actividad 28 - Ciclos en PHP
            </h1>
        </header>
        <div class="contenedor">
    <?php
        $cars = array (
        array("Volvo", 22, 18),
        array("BMW", 15, 13),
        array("Saab", 5, 2),
        array("Land Rover", 17, 15)
        );
             
        for ($i = 0; $i < 4; $i++) {
            for ($j = 0; $j < 3; $j++) {
                if ($j == 0) {
                    echo $cars[$i][$j];
                } elseif ($j == 1) {
                    echo ": In stock: " . $cars[$i][$j];
                } elseif ($j == 2) {
                    echo ", sold: " . $cars[$i][$j] . ".<br>";
                }
            }
        }

        
    ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>
