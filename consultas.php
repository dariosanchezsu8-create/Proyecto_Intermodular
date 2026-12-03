<?php
    $prueba = "Hola";
   
 
    function connect() : PDO{
        $dsn = "mysql:host=localhost;dbname=insulinapp;charset=utf8mb4";
 
        $pdo = new PDO($dsn, "root", "");
        return $pdo;
    }
 
    // Usuarios
    function getAllUsuarios() : array{
        $pdo = connect();
        $sql = 'SELECT idUsuario,pwd,email, nomUsuario, nombre, fechaNacimiento, sexo, telefono, tipoUsuario
            FROM usuario
            ORDER BY idUsuario';
 
        $stmt = $pdo->query($sql);
 
        return $stmt->fetchAll(PDO::FETCH_OBJ);
 
    }
 
   function getUsuariosByName($nombre):array{
        $pdo=connect();
        $sql='SELECT idUsuario, nomUsuario, nombre, fechaNacimiento, sexo, telefono, tipoUsuario
            FROM usuario 
            WHERE nomUsuario=?
            LIMIT 1;';

        $comando=$pdo ->prepare();
        bind_param('s',$nombre);
        $comando->execute([$nombre]);
        $comando=$result->get_result();
        $usuario=$result->fech_assoc();
   }


   function updateUsuarioById($idUsuario,$nomUsuario,$pwd,$email,$tlf,$nombre,$fechaNacimiento,$sexo,$tipoUsuario){
        $pdo=connect();
        $sql="UPDATE idUsuario,nomUsuario,pwd, email, nombre,fechaNacimiento,sexo, telefono, tipoUsuario
        FROM usuario
        SET idUsuario=:idUsuario, pwd=:pwd, nombre=:nom, fechaNacimiento=:fecha, telefono=:tlf sexo=:sexo, email=:email tipoUsuario=: tUsuario
        WHERE idUsuario=:idUsuario;";
        $comando=$pdo->prepare();
        $comando->execute([
        ":idUsuario"=>$idUsuario,
        ":nom"=>$nomUsuario,
        ":pwd"=>$pwd,
        "email:"=>$email,
        "telefono"=>$tlf,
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