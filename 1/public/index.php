<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LAMP con Docker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container mt-4">
    <h1 class="text-center mb-4"><img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" width="40"> Usuarios del sistema</h1>

    <?php
    $host = 'db';
    $user = 'user1';
    $password = 'user1.pa55';
    $database = 'db_ejm1';

    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        echo '<div class="alert alert-danger">Error de conexión: ' . mysqli_connect_error() . '</div>';
    } else {
        $query = 'SELECT * FROM Usuarios';
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo '<table class="table table-striped table-bordered">';
            echo '<thead class="table-dark"><tr><th>ID</th><th>Nombre del Usuario</th></tr></thead>';
            echo '<tbody>';

            while($row = mysqli_fetch_assoc($result)) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                echo '<td>' . htmlspecialchars($row['nombre']) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            mysqli_free_result($result);
        } else {
            echo '<div class="alert alert-warning">Error en la consulta: ' . mysqli_error($conn) . '</div>';
        }

        mysqli_close($conn);
    }
    ?>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Agregar nuevo usuario</h5>
        </div>
        <div class="card-body">
            <form id="userForm" action="agregar_usuario.php" method="POST" novalidate>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <button type="submit" class="btn btn-primary">Agregar Usuario</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
