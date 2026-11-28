<html>
    <head>
        <title>Formulario</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>

    <body>
        <header>
            <h1>
                Actividad 31 - Formulario Anagramas
            </h1>
        </header>
        <div class="contenedor">
        <?php
            $palabra1 = $_POST['palabra1'];
            $palabra2 = $_POST['palabra2'];

            strtoupper($palabra1);
            strtoupper($palabra2);

            $palabra1 = str_split($palabra1);
            $palabra2 = str_split($palabra2);

            sort($palabra1);
            sort($palabra2);

            implode($palabra1);
            implode($palabra2);

            if ($palabra1 == $palabra2)
            {
                echo "Las palabras son anagramas";
            }
            else
            {
                echo "Las palabras no son anagramas";
            }

        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
    
</html>
