<?php
require_once 'conexion.php';
require_once 'consultas.php';
session_start();


if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['nomRegistro']) && isset($_POST['pwdRegistro'])){
        $nombreUsu=$_POST['nomUsuRegistro'];
        $pwd=$_POST['pwdRegistro'];
        $fechaNac=$_POST['fechaRegistro'];
        $nombre=$_POST['nomRegistro'];
        $fechaNac=$_POST['fechaRegistro'];
        $sexo=$_POST['sexo'];
        

        $usuarios=getAllUsuarios();
        foreach($usuarios as $usuario){
                $usuario->pwd=password_hash($usuario->pwd,PASSWORD_ARGON2ID);
                if($usuario->nomUsuario==$nombre && password_verify($pwd, $usuario->pwd)) {
                    echo "<p style='color:red;'>Usuario y clave existentes.</p>";
        }else{
                $sql_insert ="INSERT INTO usuario (nomUsuario, pwd, nombre,fechaNacimiento,sexo,tipoUsuario) 
                VALUES (:nomUsu, :contra,:nom,:fecha,:sexo,:tipoUsu)";
                $stmt=$pdo->prepare($sql_insert);
                $stmt->execute([       
                ':nomUsu' => $nombreUsu,
                ':contra' => $pwd,
                ':nom'=>$nombre,
                ':fecha'=>$fechaNac,
                ':sexo'=>$sexo,
                ':tipoUsu'=>0
                ]);
                header("Location: login_up.php");
                exit();
         }
      }
    }
}else{

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro.php</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<h1>REGISTRO DE USUARIO</h1>
    <form action="" method="POST">
    <fieldset>
        <legend><b>Registro Usuario</b></legend>

        <label for="usuario">Nombre: </label>
        <input type="text" name="nomRegistro">
        <br></br>
        <label for="usuario">Nombre de Usuario: </label>
        <input type="text" name="nomUsuRegistro">
        <br></br>
        <label for="clave">Clave: </label>
        <input type="password" name="pwdRegistro">
        <br></br> 
        <label for="usuario">Fecha Nacimiento: </label>
        <input type="date" name="fechaRegistro">
        <br></br>
        <label for="sexo">Sexo: </label>
        <br></br>
        <label>H<input type="radio" name="sexo" value="H"></label>
        <label>M<input type="radio" name="sexo" value="M"></label>
        <br></br>
        <button type="submit">Registrarse</button>
    </form>
    </fieldset>
</body>
</html>