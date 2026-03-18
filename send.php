<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Registro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background-color: #f0f4f8;
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        h1 {
            color: #2d3748;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        .section {
            margin-bottom: 1.5rem;
            padding: 1rem;
            border-radius: 8px;
            background-color: #f7fafc;
        }
        .section h2 {
            color: #4a5568;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .success {
            color: #2f855a;
            background-color: #f0fff4;
            border: 1px solid #c6f6d5;
        }
        .error {
            color: #c53030;
            background-color: #fff5f5;
            border: 1px solid #fed7d7;
        }
        .info {
            color: #2b6cb0;
            background-color: #ebf8ff;
            border: 1px solid #bee3f8;
        }
        pre {
            background-color: #edf2f7;
            padding: 1rem;
            border-radius: 6px;
            overflow-x: auto;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        .item {
            margin: 0.5rem 0;
            padding: 0.5rem;
            border-radius: 4px;
        }
        .item.valid {
            background-color: #f0fff4;
            color: #2f855a;
        }
        .item.invalid {
            background-color: #fff5f5;
            color: #c53030;
        }
        .btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.8rem 1.5rem;
            background-color: #2b6cb0;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #2c5282;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Resultado del Registro</h1>

        <?php
        if(isset($_POST['send'])){
            echo '<div class="section success">';
            echo '<h2>✅ Botón "send" detectado correctamente</h2>';
            echo '</div>';
            
            echo '<div class="section info">';
            echo '<h2>📋 Datos recibidos por POST</h2>';
            echo '<pre>';
            print_r($_POST);
            echo '</pre>';
            echo '</div>';

            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $age = isset($_POST['age']) ? trim($_POST['age']) : '';
            $carrera1 = isset($_POST['carrera1']) ? trim($_POST['carrera1']) : '';
            $carrera2 = isset($_POST['carrera2']) ? trim($_POST['carrera2']) : '';
            $carrera3 = isset($_POST['carrera3']) ? trim($_POST['carrera3']) : '';

            echo '<div class="section info">';
            echo '<h2>🔍 Valores después de limpiar</h2>';
            echo '<div class="item valid">name: "' . $name . '" (longitud: ' . strlen($name) . ')</div>';
            echo '<div class="item valid">age: "' . $age . '" (longitud: ' . strlen($age) . ')</div>';
            echo '<div class="item valid">carrera1: "' . $carrera1 . '" (longitud: ' . strlen($carrera1) . ')</div>';
            echo '<div class="item valid">carrera2: "' . $carrera2 . '" (longitud: ' . strlen($carrera2) . ')</div>';
            echo '<div class="item valid">carrera3: "' . $carrera3 . '" (longitud: ' . strlen($carrera3) . ')</div>';
            echo '</div>';

            $campos_validos = true;
            $errores = [];
            if(strlen($name) < 1) { $campos_validos = false; $errores[] = "name está vacío o tiene menos de 1 carácter"; }
            if(strlen($age) < 1) { $campos_validos = false; $errores[] = "age está vacío o tiene menos de 1 carácter"; }
            if(strlen($carrera1) < 1) { $campos_validos = false; $errores[] = "carrera1 está vacío o tiene menos de 1 carácter"; }
            if(strlen($carrera2) < 1) { $campos_validos = false; $errores[] = "carrera2 está vacío o tiene menos de 1 carácter"; }
            if(strlen($carrera3) < 1) { $campos_validos = false; $errores[] = "carrera3 está vacío o tiene menos de 1 carácter"; }

            if($campos_validos){
                echo '<div class="section success">';
                echo '<h2>✅ Todos los campos son válidos</h2>';
                echo '</div>';
                
                $fecha = date("d/m/y");

                $consulta = "INSERT INTO datos(Nombre, Edad, Carrera1, Carrera2, Carrera3, fecha_registro) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conex, $consulta);
                
                if($stmt){
                    mysqli_stmt_bind_param($stmt, "sissss", $name, $age, $carrera1, $carrera2, $carrera3, $fecha);
                    $resultado = mysqli_stmt_execute($stmt);
                    
                    if($resultado){
                        echo '<div class="section success">';
                        echo '<h2>✅ Registro Exitoso</h2>';
                        echo '<p>Los datos se han guardado correctamente en la base de datos.</p>';
                        echo '</div>';
                    }else{
                        echo '<div class="section error">';
                        echo '<h2>❌ Ocurrió un error al ejecutar</h2>';
                        echo '<p>' . mysqli_stmt_error($stmt) . '</p>';
                        echo '</div>';
                    }
                    
                    mysqli_stmt_close($stmt);
                }else{
                    echo '<div class="section error">';
                    echo '<h2>❌ Error al preparar la consulta</h2>';
                    echo '<p>' . mysqli_error($conex) . '</p>';
                    echo '</div>';
                }
            }else{
                echo '<div class="section error">';
                echo '<h2>❌ Llena Todos los Campos</h2>';
                echo '<ul>';
                foreach($errores as $error){
                    echo '<li>' . $error . '</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
        }else{
            echo '<div class="section error">';
            echo '<h2>❌ No se detectó el botón "send" en la solicitud POST</h2>';
            echo '</div>';
        }
        ?>

        <a href="formulario-deregistro.html" class="btn">Volver al Formulario</a>
    </div>
</body>
</html>