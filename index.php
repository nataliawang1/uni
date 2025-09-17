<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro e Inscripción</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_alumno'])) {

        $servername = "localhost";
        $username   = "root";
        $password   = "";
        $dbname     = "uni";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("La conexión falló: " . $conn->connect_error);
        }

        $codigo    = $_POST['codigo'];
        $nombre    = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $edad      = $_POST['edad'];
        $telefono  = $_POST['telefono'];

        $sql = "INSERT INTO alumnos (Codigo, Nombre, Apellidos, Edad, Telefono)
                VALUES ('$codigo', '$nombre', '$apellidos', '$edad', '$telefono')";

        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'> El alumno fue agregado</p>";
        } else {
            echo "<p style='color: red;'> Error: " . $sql . "<br>" . $conn->error . "</p>";
        }

        $conn->close();
    }
    ?>

    <form action="" method="POST">
        <h1>Agregar Alumno</h1>

        <label for="codigo">Código:</label>
        <input type="text" id="codigo" name="codigo" required> <br>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required> <br>

        <label for="apellidos">Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" required> <br>

        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" required> <br>

        <label for="telefono">Teléfono:</label>
        <input type="tel" id="telefono" name="telefono" required> <br>

        <input type="submit" name="agregar_alumno" value="Agregar Alumno">
    </form>

    <hr>

    <?php
    $conn = new mysqli("localhost", "root", "", "uni");

    if ($conn->connect_error){
        die("Conexion fallida: " . $conn->connect_error);
    }

    $alumnos_query = "SELECT Codigo, Nombre, Apellidos FROM alumnos";
    $alumnos_result = $conn->query($alumnos_query);

 
    $carreras_query = "SELECT Codigo, Nombre FROM carreras";
    $carreras_result = $conn->query($carreras_query);

  
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_inscripcion'])){
        $codigoAlumno = $_POST['alumno'];
        $codigoCarrera = $_POST['carrera'];
        $fecha = date('Y-m-d');

        $sql = "INSERT INTO Inscripciones (Fecha, CodigoAlumno, CodigoCarrera) 
                VALUES ('$fecha', '$codigoAlumno', '$codigoCarrera')";

        if ($conn->query($sql) === TRUE){
            echo "<p style='color: green;'> Inscripción registrada</p>";
        } else {
            echo "<p style='color: red;'> Error:" . $sql . "<br>" . $conn->error . "</p>";
        }
    }
    ?>

    <form action="index.php" method="POST">
        <h1>Registrar Inscripción</h1>

        <label for="alumno">Selecciona Alumno: </label><br>
        <select name="alumno" id="alumno" required>
            <option value="">Seleccione un alumno</option>
            <?php
            while($alumno = $alumnos_result->fetch_assoc()){
                echo "<option value='{$alumno['Codigo']}'>
                        {$alumno['Nombre']} {$alumno['Apellidos']} (Codigo: {$alumno['Codigo']})
                      </option>";
            }
            ?>
        </select><br><br>

        <label for="carrera">Selecciona Carrera: </label><br>
        <select name="carrera" id="carrera" required>
            <option value="">Seleccione una carrera</option>
            <?php
            while ($carrera = $carreras_result->fetch_assoc()){
                echo "<option value='{$carrera['Codigo']}'>
                        {$carrera['Nombre']} (Codigo: {$carrera['Codigo']})
                      </option>";
            }
            ?>
        </select><br><br>

        <input type="submit" name="registrar_inscripcion" value="Registrar Inscripción">
    </form>

    <?php
    $conn->close();
    ?>
</body>
</html>
