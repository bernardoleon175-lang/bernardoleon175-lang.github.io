<?php
include 'conexion.php';
mysqli_set_charset($conex, 'utf8mb4');

$programa = isset($_GET['programa']) ? trim($_GET['programa']) : '';
$costo = isset($_GET['costo']) ? floatval($_GET['costo']) : 0;
$requisitos = isset($_GET['requisitos']) ? trim($_GET['requisitos']) : '';

$sql = "SELECT c.nombre AS carrera, u.nombre AS universidad, u.categoria, u.ciudad, u.estado, u.mapa_embed, u.logo, c.costo, c.requisitos 
        FROM Carreras c 
        JOIN Universidades u ON c.universidad_id = u.id 
        WHERE 1=1";

$params = [];
$types = '';

if (!empty($programa)) {
    $sql .= " AND c.nombre LIKE ?";
    $params[] = "%$programa%";
    $types .= 's';
}

if ($costo > 0) {
    $sql .= " AND c.costo >= ?";
    $params[] = $costo;
    $types .= 'd';
}

if (!empty($requisitos)) {
    $sql .= " AND c.requisitos LIKE ?";
    $params[] = "%$requisitos%";
    $types .= 's';
}

$stmt = mysqli_prepare($conex, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Consulta</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f4f8;
            padding: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
        }

        h1 {
            color: #2b3a55;
            text-align: center;
            margin-bottom: 2.5rem;
            font-size: 2rem;
            font-weight: 700;
        }

        .carrera-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .carrera-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
        }

        .carrera-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .carrera-header h2 {
            color: #2b3a55;
            font-size: 1.6rem;
            font-weight: 600;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            color: #4a5568;
            font-size: 1rem;
        }

        .info-row strong {
            color: #2b3a55;
            min-width: 100px;
        }

        .universidad-details {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .logo-universidad {
            max-width: 200px;
            max-height: 200px;
            object-fit: contain;
            border-radius: 8px;
            background: #ffffff;
            padding: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .mapa-universidad {
            flex: 1;
            min-width: 350px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .mapa-universidad iframe {
            width: 100%;
            height: 280px;
            border: none;
        }

        .error-card {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
        }

        .error-card h2 {
            color: #c53030;
            font-size: 1.6rem;
            margin-bottom: 1rem;
        }

        .error-card p {
            color: #4a5568;
            font-size: 1rem;
        }

        .costo {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2f855a;
        }
        .back-link {
    width: 30%;
    padding: 10px;
    background-color: #0d2a47;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'Arial', sans-serif;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 12px;
    box-shadow: 0 5px 10px rgba(44, 62, 80, 0.2);
    letter-spacing: 0.5px;
}

.back-link:hover {
    background-color: #1a4f84;
    color: #0f1113;
    text-decoration: underline;
    transform: translateX(3px);
}
    </style>
</head>
<body>
    <div class="container">
        <h1>Resultados de tu Búsqueda</h1>

        <?php if (mysqli_num_rows($resultado) > 0): ?>
            <?php while ($res = mysqli_fetch_assoc($resultado)): ?>
                <div class="carrera-card">
                    <div class="carrera-header">
                        <h2>📚 <?php echo $res['carrera']; ?></h2>
                    </div>

                    <div class="info-row">
                        <strong>🏫 Universidad:</strong>
                        <span><?php echo $res['universidad']; ?></span>
                    </div>

                    <div class="info-row">
                        <strong>📂 Categoría:</strong>
                        <span><?php echo $res['categoria']; ?></span>
                    </div>

                    <div class="info-row">
                        <strong>📍 Ubicación:</strong>
                        <span><?php echo $res['ciudad']; ?>, <?php echo $res['estado']; ?></span>
                    </div>

                    <div class="info-row costo">
                        <strong>💰 Costo:</strong>
                        <span>$<?php echo number_format($res['costo'], 2); ?></span>
                    </div>

                    <div class="info-row">
                        <strong>📋 Requisitos:</strong>
                        <span><?php echo $res['requisitos']; ?></span>
                    </div>

                    <div class="universidad-details">
                        <?php if (!empty($res['logo'])): ?>
                            <img src="<?php echo $res['logo']; ?>" alt="Logo de <?php echo $res['universidad']; ?>" class="logo-universidad">
                        <?php endif; ?>

                        <?php if (!empty($res['mapa_embed'])): ?>
                            <div class="mapa-universidad">
                                <?php echo $res['mapa_embed']; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="error-card">
                <h2>❌ No se encontraron resultados</h2>
                <p>Intenta con otros términos de búsqueda o verifica los datos ingresados.</p>
            </div>
        <?php endif; ?>
    </div>
    <a href="index.html" class="back-link">Volver a Universidades Destacadas</a>

    <?php
    mysqli_stmt_close($stmt);
    mysqli_close($conex);
    ?>
</body>
</html>