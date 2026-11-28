<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cliente Servicio Productos</title>
</head>
<body>
    <h1>Gestión de productos (Servicio Web)</h1>

    <form action="peticion.php" method="post">
        <h2>Obtener productos (GET)</h2>
        Nombre: <input type="text" name="nombre">
        <input type="submit" name="consultarGet" value="Consultar GET">
    </form>
    <hr>

    <form action="peticion.php" method="post">
        <h2>Alta de producto (POST)</h2>
        Nombre: <input type="text" name="nombre" required>
        Precio: <input type="number" step="0.01" name="precio" required>
        Stock: <input type="number" name="stock" required>
        <input type="submit" name="insertarPost" value="Alta POST">
    </form>
    <hr>

    <form action="peticion.php" method="post">
        <h2>Actualizar producto (PUT)</h2>
        Nombre: <input type="text" name="nombre" required>
        Precio: <input type="number" step="0.01" name="precio" required>
        Stock: <input type="number" name="stock" required>
        <input type="submit" name="actualizarPut" value="Actualizar PUT">
    </form>
    <hr>

    <form action="peticion.php" method="post">
        <h2>Borrar producto (DELETE)</h2>
        Nombre: <input type="text" name="nombre" required>
        <input type="submit" name="borrarDelete" value="Borrar DELETE">
    </form>
    <hr>

    <h2>Peticiones directas a URL (GET y PUT)</h2>
    <a href="peticion.php?urlGet=1">Petición URL GET</a><br>
    <a href="peticion.php?urlPut=1&nombre=Raton&precio=19.99&stock=20">Petición URL PUT</a>
</body>
</html>