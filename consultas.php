<?php
    $prueba = "Hola";
   
 
    function connect() : PDO{
        $dsn = "mysql:host=localhost;dbname=insulinapp;charset=utf8mb4";
 
        $pdo = new PDO($dsn, "root", "",$opciones);
        return $pdo;
    }
 
    // Usuarios
    function getAllUsuarios() : array{
        $pdo = connect();
        $sql = 'SELECT idUsuario,pwd, nomUsuario, nombre, fechaNacimiento, sexo, tipoUsuario
            FROM usuario
            ORDER BY idUsuario';
 
        $stmt = $pdo->query($sql);
 
        return $stmt->fetchAll(PDO::FETCH_OBJ);
 
    }
 
   function getUsuariosByName($nombre):array{
        $pdo=connect();
        $sql='SELECT idUsuario, nomUsuario, nombre, fechaNacimiento, sexo, tipoUsuario
            FROM usuario 
            WHERE nomUsuario=?
            LIMIT 1;';

        $comando=$pdo ->prepare();
        bind_param('s',$nombre);
        $comando->execute([$nombre]);
        $comando=$result->get_result();
        $usuario=$result->fech_assoc();
   }


   function updateUsuarioById($idUsuario,$nomUsuario,$pwd,$nombre,$fechaNacimiento,$sexo,$tipoUsuario){
        $pdo=connect();
        $sql="UPDATE idUsuario,nomUsuario,nombre,fechaNacimiento,sexo, tipoUsuario
        FROM usuario
        SET idUsuario=:idUsuario, pwd=:pwd, nombre=:nom, fechaNacimiento=:fecha, sexo=:sexo, tipoUsuario=: tUsuario
        WHERE idUsuario=:idUsuario;";
        $comando=$pdo->prepare();
        $comando->execute([
        ":idUsuario"=>$idUsuario,
        ":nom"=>$nomUsuario,
        ":pwd"=>$pwd,
        ":fecha"=>$fechaNacimiento,
        ":sexo"=>$sexo,
        "tUsuario"=>$tipoUsuario
        ]);
        return $comando->rowCount()>0;


   }
       function delete($idUsuario,$nomUsuario,$pwd,$nombre,$fechaNacimiento,$sexo,$tipoUsuario){
        $pdo=connect();
        $sql="DELETE FROM usuario WEHRE idUsuario=:idUsuario";
        $comando=$pdo->prepare();
        $comando->execute([":idUsuario"=>$idUsuario]);
        return $comando->rowCount()>0;


   }
 
?>