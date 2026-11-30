<?php
//Clasificar por tipo de usuario
session_start();

if($_SERVER['REQUEST_METHOD']==="GET"){

    if(!isset($_SESSION)){
        header("Location: login_up.php");
        exit();
    }
    if($_SESSION['tipoUsu']==0){
        header("Location: interfaz.php");
        exit();
    }elseif($_SESSION['tipoUsu']==1){
        header("Location: admin.php");
        exit();
    }else{
       header("Location: salir.php");
    }
}
?>