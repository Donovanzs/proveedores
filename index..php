<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<form class="formulario" action="guardar.php" method="POST">

    <div class="encabezado">
        Datos del proveedor
    </div>

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Dirección</label>
    <textarea name="direccion" required></textarea>

    <div class="fila">
        <div class="columna">
            <label>Teléfono residencial</label>
            <input type="text" name="telefono">
        </div>

        <div class="columna">
            <label>Celular</label>
            <input type="text" name="celular">
        </div>
    </div>

    <label>Email</label>
    <input type="email" name="email">

    <button type="submit">Guardar</button>

</form>

</body>
</html>
