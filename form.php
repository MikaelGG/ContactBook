<?php
   //llamar el archivo
   include_once 'conexion.php';
//mostrar datos de la bd 
$sql_mostrar="SELECT * FROM tbl_registroprestador"; 
$consulta_mostrar = $pdo->prepare($sql_mostrar);
$consulta_mostrar->execute();
//traer un arreglo o vector 

$resultado_mostrar= $consulta_mostrar->fetchAll();
//var_dump($resultado_mostrar);





if ($_POST) {
    //capturando los valores del formulario
    $nombre = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $servicio = $_POST['servicio'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $area_cobertura =  $_POST['area_cobertura'];

    //sentencia sql para insertar
    $sql_insertar = "INSERT INTO tbl_registroprestador(nombres,apellidos,servicio,celular,correo,contrasena,area_cobertura)
    VALUES (?,?,?,?,?,?,?)";
    //preparar la consulta por pdo
    $consulta_insertar = $pdo->prepare($sql_insertar);
    //ejecutar la consulta
    $consulta_insertar->execute(array($nombre,$apellidos,$servicio,$celular,$correo,$contrasena,$area_cobertura));
    //Redireccionar o refrescar
    header('location:form.php');
}

   /* llenando formulario para editar */
   if ($_GET) {
    $id_editar = $_GET['id'];
    //sentencia sql
    $sql_editar_usu = "SELECT * FROM tbl_registroprestador WHERE id=?";
    //preparar sentencia
    $consulta_editar_usu = $pdo->prepare($sql_editar_usu);
    //ejecutar sentencia
    $consulta_editar_usu->execute(array($id_editar));
    //
    $resultado_editar_usu=$consulta_editar_usu->fetch();
    //mostrar
    //var_dump($resultado_editar_usu);
}




?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <title>Contact Book</title>
    <link class="icon" rel="icon" type="image/png" href="img/icon.jpeg">
    <!-- Bootstrap core CSS -->
<link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
<header>
  <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
    <a class="navbar-brand" href="#">Contact Book</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link btn btn-secondary" href="index.html">Inicio <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item active">
          <a class="nav-link btn btn-secondary" href="sing_in.php">Iniciar sesión</a>
        </li>	
        <li class="nav-item active">
          <a class="nav-link btn btn-secondary" href="form.php">Registrarse</a>
        </li>
      </ul>
      <form class="form-inline mt-2 mt-md-0">
        <input class="form-control mr-sm-2" type="text" placeholder="Buscar" aria-label="Buscar">
        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Buscar</button>
      </form>
    </div>
  </nav>
</header>

<!--****************************************************************************************** -->

      <?php if (!$_GET) : ?>
        <h1>Registro de usuarios</h1>
      <!-- Formulario de registro-->

      <h4 class="mb-3">Datos personales</h4>
      <form action="" method="POST">
      <label for="">Nombre</label>
      <input type="text" name="nombres" placeholder="ingrese nombres">
      <br>
      <br>
      <label for="">Apellido</label>
      <input type="text" name="apellidos" placeholder="ingrese apellidos">
      <br>
      <br>
      <label for="">Servicio</label>
      <input type="text" name="servicio" placeholder="ingrese servicio">
      <br>
      <br>
      <label for="">Celular</label>
      <input type="text" name="celular" placeholder="ingrese celular">
      <br>
      <br>
      <label for="">Correo</label>
      <input type="text" name="correo" placeholder="ingrese correo">
      <br>
      <br>
      <label for="">contrasena</label>
      <input type="text" name="contrasena" placeholder="ingrese contrasena">
      <br>
      <br>
      <label for="">Area de cobertura</label>
      <input type="text" name="area_cobertura" placeholder="ingrese area cobertura">
      <br>
      <br>
      <button type="submit">Registrarse</button>

  
    </form>
    <br>
    <br>
      <?php  endif ?>

      


<!--****************************************************************************************** -->


<!--formulario de editar -->

    
      <!-- Formulario de edicion-->
      <?php if ($_GET) : ?>
        <h2>Editar de usuarios</h2>
      <form method="GET" action="editar.php" >
      <label for="">Nombre</label>
      <input type="text" name="nombres" value="<?php echo $resultado_editar_usu['nombres'] ?> ">
      <br>
      <br>
      <label for="">Apellido</label>
      <input type="text" name="apellidos" value="<?php echo $resultado_editar_usu['apellidos'] ?>">
      <br>
      <br>
      <label for="">Servicio</label>
      <input type="text" name="servicio" value="<?php echo $resultado_editar_usu['servicio'] ?>">
      <br>
      <br>
      <label for="">Celular</label>
      <input type="text" name="celular" value="<?php echo $resultado_editar_usu['celular'] ?>">
      <br>
      <br>
      <label for="">Correo</label>
      <input type="text" name="correo" value="<?php echo $resultado_editar_usu['correo'] ?>">
      <br>
      <br>
      <label for="">Contrasena</label>
      <input type="text" name="contrasena" value="<?php echo $resultado_editar_usu['contrasena'] ?>">
      <br>
      <br>
      <label for="">Area de cobertura</label>
      <input type="text" name="area_cobertura" value="<?php echo $resultado_editar_usu['area_cobertura'] ?>">
      <br>
      <br>
      <input type="hidden" name="id" value="<?php echo $resultado_editar_usu['id'] ?>">

    <button type="submit">Editar</button>
    </form>
    <br>
    <br>
<?php  endif  ?>


<!--******************************************************************************************************** -->
<!--dibujo tabla usuario -->
<h2>Lista de usarios</h2>
        <table style= "border:1px solid black">
            <thead>
                <tr style= "border:1px solid black">
                    <th style= "border:1px solid black">nombres</th>
                    <th style= "border:1px solid black">apellidos</th>
                    <th style= "border:1px solid black">servicio</th>
                    <th style= "border:1px solid black">celular</th>
                    <th style= "border:1px solid black">correo</th>
                    <th style= "border:1px solid black">areacobertura</th>
                </tr>
            </thead>
<!--cuerpo de la tabla -->
<tbody style= "border:1px solid black">
 <!--ciclo para llenar la tabla -->   
    <?php foreach ($resultado_mostrar as $datos):  ?>
        <tr style= "border:1px solid black">
            <td style= "border:1px solid black"><?php echo $datos ['nombres']; ?> </td>
            <td style= "border:1px solid black"><?php echo $datos ['apellidos']; ?> </td>
            <td style= "border:1px solid black"><?php echo $datos ['servicio']; ?> </td>
            <td style= "border:1px solid black"><?php echo $datos ['celular']; ?> </td>
            <td style= "border:1px solid black"><?php echo $datos ['correo']; ?> </td>
            <td style= "border:1px solid black"><?php echo $datos ['area_cobertura']; ?> </td>
            <!--Botones eliminar y editar -->
            <td style= "border:1px solid black"><a href="form.php?id=<?php echo $datos['id']; ?>"><button>Editar</button>
            <td style= "border:1px solid black"><a href="eliminar.php?id=<?php echo $datos['id']; ?>"><button>Eliminar</button>
        
        </tr>
        <?php endforeach ?>
    
    </tbody>         
     </table>

</body>
</html>