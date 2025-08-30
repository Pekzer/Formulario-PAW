<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="estilo.css">
    <title>Formulario PAW</title>
</head>
<body>
    <div class="formulario">
        <table class="tablaFormulario">
            <form action="formulario.php", method="post">
            
            <tr>
                <td>
                    <label for="Nombre">Nombre</label>
                    <input type="text" id="aombre" name="nombre" required>
                </td>
            </tr>
            
            <tr>
                <td>
                    <label for="Apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" required>
                </td>
            </tr>
          
            <tr>
                <td>
                    <label for="Cuenta Solicitada">Cuenta Solicitada</label>
                    <input type="text" id="cuenta" name="cuenta" required><span>@paw.unsa.edu.ar</span>
                </td>
            </tr>           

            <tr>
                <td>
                    <label for="Password">Password</label>
                    <input type="password" id="password" name="password" required>
                </td>
            </tr>

            <label for="sexo"></label><br/>
            <tr><td><input type="radio" id="sexo" name="sexo" value="hombre"> Hombre</td></tr>
            <tr><td><input type="radio" id="sexo" name="sexo" value="mujer"> Mujer</td></tr>
            
            <tr><td>Fecha Nac. <input type="date" id="fecha_nac" name="fecha_nac" required></td></tr>
            <tr><td>Comentario: <textarea id="comentario" name="comentario"></textarea></td></tr>

            <tr>
                <td>
                    <input type="submit" value="Enviar">
                    <input type="reset" value="Cancelar">
                </td>
            </tr>
            </form>
        </table>
    </div>
    <?php
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\Exception;
        use PHPMailer\PHPMailer\SMTP;

        require 'vendor/autoload.php';

        $mensaje = "";
        $claseMensaje = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Recoger y sanitizar los datos del formulario
            $nombre = htmlspecialchars($_POST['nombre']);
            $apellido = htmlspecialchars($_POST['apellido']);
            $cuenta = htmlspecialchars($_POST['cuenta']);
            $password = htmlspecialchars($_POST['password']);
            $sexo = htmlspecialchars($_POST['sexo']);
            $fecha_nac = htmlspecialchars($_POST['fecha_nac']);
            $comentario = htmlspecialchars($_POST['comentario']);

            $mail = new PHPMailer(true);

            try {
                // Configuración del servidor SMTP
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; 
                $mail->SMTPAuth = true;
                $mail->Username = 'gonzalo.herrera@exa.unsa.edu.ar'; 
                $mail->Password = 'Contraseña';  
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('gonzalo.herrera@exa.unsa.edu.ar', 'Formulario PAW');
                $mail->addAddress('gonzalonherrera9000@gmail.com', 'Gonzalo Herrera'); //Destinatario

                $mail->isHTML(true);
                $mail->Subject = 'Nuevo formulario de registro PAW';
                $mail->Body = "
                    <h2>Nuevo registro en el formulario PAW</h2>
                    <p><strong>Nombre:</strong> $nombre</p>
                    <p><strong>Apellido:</strong> $apellido</p>
                    <p><strong>Cuenta solicitada:</strong> $cuenta@paw.unsa.edu.ar</p>
                    <p><strong>Sexo:</strong> $sexo</p>
                    <p><strong>Fecha de nacimiento:</strong> $fecha_nac</p>
                    <p><strong>Comentario:</strong> $comentario</p>
                    <p><strong>Contraseña:</strong> $password</p>
                ";

                $mail->AltBody = "Nuevo registro en el formulario PAW\n
                    Nombre: $nombre\n
                    Apellido: $apellido\n
                    Cuenta solicitada: $cuenta@paw.unsa.edu.ar\n
                    Sexo: $sexo\n
                    Fecha de nacimiento: $fecha_nac\n
                    Comentario: $comentario\n
                    Contraseña: $password";

                $mail->send();
                $mensaje = "El formulario se ha enviado con éxito.";
                $claseMensaje = "success";
            } catch (Exception $e) {
                $mensaje = "Error al enviar el mensaje: {$mail->ErrorInfo}";
                $claseMensaje = "error";
            }
        }
        ?>
    <footer>Herrera Gonzalo - UNSA 2025</footer>
</body>
</html>