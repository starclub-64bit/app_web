<html>
    <head>
        <title>Operadores Matemáticos</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="css/general.css" media="all">
    </head>
    <body>
        <header><h1>Actividad 22 - Operadores Matemáticos</h1></header>
        <div class="contenedor">
        <h3>Calcular el IVA</h3>
        <?php
        $precio=100;
        $iva=0.16;
        $total=$precio*$iva+$precio;
        echo "Precio del producto: $precio <br>";
        echo "IVA es: $iva <br>";
        echo "Total: $total";
        ?>
        </div>
        <footer>
            <p>Renata Rodríguez Martínez | 189363</p>
        </footer>
    </body>
</html>