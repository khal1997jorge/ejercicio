<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto PHP - GET y POST</title>

    <!-- ====== ESTILOS CSS ====== -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .contenedor {
            width: 60%;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1, h2 {
            color: #2c3e50;
        }

        .menu a {
            text-decoration: none;
            color: #ffffff;
            background-color: #3498db;
            padding: 8px 15px;
            margin-right: 5px;
            border-radius: 4px;
        }

        .menu a:hover {
            background-color: #2980b9;
        }

        .resultado {
            margin-top: 15px;
            padding: 10px;
            background-color: #ecf0f1;
            border-left: 5px solid #3498db;
        }

        form {
            margin-top: 15px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #2ecc71;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #27ae60;
        }

        hr {
            margin: 30px 0;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Sitio Web Educativo</h1>

   
    <h2>Navegación</h2>

    <div class="menu">
        <a href="index.php?seccion=Inicio">Inicio</a>
        <a href="index.php?seccion=Unidades">Unidades</a>
        <a href="index.php?seccion=Contacto">Contacto</a>
    </div>

    <?php
    if (isset($_GET['seccion'])) {
        echo "<div class='resultado'>";
        echo "<strong>Sección seleccionada:</strong> " . $_GET['seccion'];
        echo "</div>";
    }
    ?>

    <hr>

    <!-- ===================== -->
    <!-- B. FORMULARIO CON POST -->
    <!-- ===================== -->
    <h2>Formulario de Contacto</h2>

    <form method="POST" action="index.php">
        <label>Nombre:</label>
        <input type="text" name="nombre">

        <label>Correo electrónico:</label>
        <input type="email" name="correo">

        <input type="submit" value="Enviar">
    </form>

    <?php
    if (isset($_POST['nombre']) && isset($_POST['correo'])) {
        echo "<div class='resultado'>";
        echo "<h3>Datos enviados:</h3>";
        echo "Nombre: " . $_POST['nombre'] . "<br>";
        echo "Correo: " . $_POST['correo'];
        echo "</div>";
    }
    ?>

</div>

</body>
</html>
