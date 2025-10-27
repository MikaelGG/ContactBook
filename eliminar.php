<?php

//capturar el id para eliminar
$id=$_GET['id'];


include_once 'conexion.php';

//sql para eliminar
$sql_eliminar = "DELETE FROM tbl_registroprestador WHERE id = ?";
$consulta_eliminar=$pdo->prepare($sql_eliminar);
//ejecutamos la consulta y le pasamos la captura del id
$consulta_eliminar->execute(array($id));
//refrescar la pagina
header('location:form.php');

?>