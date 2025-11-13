<?php
include "conexion.php";
// require
if(isset($_POST['btn_insertar'])){
    $nombre=$_POST['nombre'];
    $apellido=$_POST['apellido'];
    $edad=$_POST['edad'];
    $direccion=$_POST['direccion'];
    $telefono=$_POST['telefono'];
    $correo=$_POST['correo'];

    $sql="insert into usuarios(nombre,apellido,edad,direccion,telefono,correo) values(:nombre,:apellido,:edad,:direccion,:telefono,:correo)";
$sql = $connect->prepare($sql);
        $sql->bindparam(':nombre',$nombre,PDO::PARAM_STR,45);
        $sql->bindparam(':apellido',$apellido,PDO::PARAM_STR,45);
        $sql->bindparam(':edad',$edad,PDO::PARAM_STR,3);
        $sql->bindparam(':direccion',$direccion,PDO::PARAM_STR,75);
        $sql->bindparam(':telefono',$telefono,PDO::PARAM_STR,15);
        $sql->bindparam(':correo',$correo,PDO::PARAM_STR,150);

        $sql->execute();
        $lastInsertId= $connect->lastInsertId();
        if($lastInsertId>0){
            echo"<script>window.location='consulta.php';</script>";
        }else{
            print_r($sql->errorInfo());
        }
         

}