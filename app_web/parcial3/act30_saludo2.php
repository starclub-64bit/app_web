<html>
    <head>
        <title>Formulario</title>
        <meta charset="UTF-8">
    </head>

    <body>
        <?php
        if ($_POST['genero'] == 0)
        {echo "Hola Sr.  ";
        }
        else
        {
        echo "Hola Sra.  ";
        }
        echo " <b> {$_POST['apellido']}</b>, un gusto saludarte";
        ?>

        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
    
</html>
