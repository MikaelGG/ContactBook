<?php
$host = "mysql:host=localhost;dbname=bd_contact_book";
$usuario = "root";
$contrasena = "";

try {
    /*parametros para conectarse a la bd */
    $pdo = NEW pdo($host,$usuario,$contrasena);
    echo"Conexion exitosa";

} catch (PDOException $e) {
    print "Error" . $e->getMesagge()."<br/>";
    die();

}

?>
