<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASENA - Sistema de Actas</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<header class="header">
    <h1>ASENA</h1>
    <p>Sistema de Automatización de Actas</p>
</header>

<div class="container">
    <h2>Listado de Actas</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['fecha']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>