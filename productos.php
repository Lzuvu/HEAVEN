
<?php
include("php/conexion.php");

$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos HEAVEN</title>
</head>

<body>

    <h1>Nuestros productos</h1>

    <div class="contenedor">

    <?php while($producto = $resultado->fetch_assoc()) { ?>

        <div class="tarjeta">

            <img
                src="img/<?php echo htmlspecialchars($producto['imagen']); ?>"
                alt="Producto"
                width="180"
            >

            <h2>
                <?php echo htmlspecialchars($producto['nombre']); ?>
            </h2>

            <p>
                <?php echo htmlspecialchars($producto['descripcion']); ?>
            </p>

            <p>
                Características:
                <?php echo htmlspecialchars($producto['caracteristicas']); ?>
            </p>

            <p>
                Categoría:
                <?php echo htmlspecialchars($producto['categoria']); ?>
            </p>

            <h3>
                $<?php echo number_format($producto['precio'], 2); ?> MXN
            </h3>

        </div>

    <?php } ?>

    </div>

    <a href="index.html">Regresar al inicio</a>

</body>
</html>

<?php
$conexion->close();
?>
