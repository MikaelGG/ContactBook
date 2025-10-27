<?php
include_once 'conexion.php';
$id = $_GET['id'];
$nombre = $_GET['nombres'];
$apellidos = $_GET['apellidos'];
$servicio = $_GET['servicio'];
$celular = $_GET['celular'];
$correo = $_GET['correo'];
$contrasena = $_GET['contrasena'];
$area_cobertura =  $_GET['area_cobertura'];

//sentencia sql

$sql_editar = "UPDATE tbl_registroprestador
SET nombres=?, apellidos=?, servicio=?, celular=?, correo=?, contrasena=?, area_cobertura=?
WHERE id=?";

//prepara consulta
$consulta_editar = $pdo->prepare($sql_editar);
//ejecutar consulta
$consulta_editar->execute(array($id,$nombre,$apellidos,$servicio,$celular,$correo,$contrasena,$area_cobertura));

//redireccionador
header('location:form.php')



?>