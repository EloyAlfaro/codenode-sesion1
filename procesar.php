<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Reserva</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Consultorio Dental Paco</h1>
    </header>

    <main>
        <section class="contenedor">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Recopilar información y limpiar espacios
                $paciente = htmlspecialchars($_POST['paciente']);
                $fecha = $_POST['fecha'];
                $hora = $_POST['hora'];
                $servicio = $_POST['servicio'];

                // Validar que el campo de texto no esté vacío
                if (!empty($paciente)) {
                    echo "<div class='mensaje-exito'>";
                    echo "<h2>✅ ¡Reserva Exitosa!</h2>";
                    echo "<p>Hola <strong>$paciente</strong>, su cita ha sido agendada correctamente.</p>";
                    echo "<ul>";
                    echo "<li><strong>Servicio:</strong> $servicio</li>";
                    echo "<li><strong>Fecha:</strong> " . date("d/m/Y", strtotime($fecha)) . "</li>";
                    echo "<li><strong>Hora:</strong> " . date("H:i", strtotime($hora)) . "</li>";
                    echo "</ul>";
                    echo "<p>Gracias por confiar en nosotros.</p>";
                    echo "<a href='index.html' class='btn-volver'>Regresar</a>";
                    echo "</div>";
                } else {
                    echo "<h2>❌ Error</h2>";
                    echo "<p>El nombre es obligatorio.</p>";
                    echo "<a href='index.html'>Intentar de nuevo</a>";
                }
            } else {
                // Si alguien intenta entrar a procesar.php sin usar el formulario
                header("Location: index.html");
            }
            ?>
        </section>
    </main>
</body>
</html>