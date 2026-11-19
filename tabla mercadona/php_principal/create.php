<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de Mercadona</title>
</head>
<body>
    <h1>Alta de Mercadona</h1>
    <form action="store.php" method="post">
        <label for="direccion">Direccion:</label>
        <input type="text"
               name="direccion"
               id="direccion"
               placeholder="Ej. Calle Acera del Darro, 98"
               required
               maxlength="150">
        <br>

        <label for="localidad">Localidad:</label>
        <input type="text"
               name="localidad"
               id="localidad"
               placeholder="Ej. Granada"
               required
               maxlength="100">
        <br>

        <label for="fecha_apertura">Fecha de apertura:</label>
        <input type="date"
               name="fecha_apertura"
               id="fecha_apertura"
               required>
        <br>

        <label for="encargado">Encargado:</label>
        <input type="text"
               name="encargado"
               id="encargado"
               placeholder="Ej. Pepe Gonzalez Ortiz"
               required
               maxlength="150">
        <br>


        <label for="telefono">Telefono:</label>
        <input type="text"
               name="telefono"
               id="telefono"
               maxlength="15">
        <br>

        <label for="ingreso_anual">Ingreso Anual:</label>
        <input type="number"
               name="ingreso_anual"
               id="ingreso_anual"
               step="0.01"
               min="0"
               max="999999999.99"
               required>
        <br>

        <button type="submit">Alta mercadona</button>
        <br>
        <a href="index.php">Volver al listado</a>

    </form>
</body>
</html>