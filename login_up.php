
<?php
/**
 * @author Darío Sánchez Suárez
 * @version 1.0
 * @since 22/11/2026
 * @link https://github.com/dariosanchezsu8-create/DWES.git
 */

session_start();
require_once 'conexion.php';
require_once 'consultas.php';

if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['nombre']) && isset($_POST['pwd'])){
        $_SESSION['nombre']=$_POST['nombre'];
        $clave=$_POST['pwd'];
        
        $codigo=getAllUsuarios();
        for($i=0;$i<count($codigo);$i++){
             $pwdBD=password_hash($codigo[$i]->pwd,PASSWORD_DEFAULT);
            if($codigo[$i]->nomUsuario==$_POST['nombre'] && password_verify($clave, $pwdBD)) {
                $_SESSION['tipoUsu']=$codigo[$i]->tipoUsuario;
                header("Location: seguridad.php");
                exit();
            }
       }
    }
          echo "<p style='color:red;'>Usuario o clave incorrectos.</p>";
       }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index.php</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
     <h1>insulinapp</h1>
    <form action="" method="POST">
        <label for="usuario">USUARIO: </label>
        <input type="text" name="nombre">
        <br></br>
        <label for="clave">CLAVE: </label>
        <input type="password" name="pwd">
        <br></br>
        <button type="submit" name="iniciar_sesion">Entrar</button>
    </form>

    <form action="sign_up.php" method="POST">
        <button type="submit" name="registrar">Registrarse</button>
    </form>
</body>
</html>