<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = 'db';
    $user = 'user1';
    $password = 'user1.pa55';
    $database = 'db_ejm1';

    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die('Error de conexión: ' . mysqli_connect_error());
    }

    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);

    $query = "INSERT INTO Usuarios (nombre) VALUES ('$nombre')";

    if (mysqli_query($conn, $query)) {
        header('Location: index.php?success=1');
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    header('Location: index.php');
}
?>
