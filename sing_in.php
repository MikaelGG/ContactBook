<!doctype html>
<html lang="en">
  <head>
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <title>Contact Book</title>
    <link rel="icon" type="image/png" href="img/icon.jpeg">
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
    <!-- Custom styles for this template -->
    <link href="signin.css" rel="stylesheet">
  </head>
  <body class="text-center">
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
    <form class="form-signin">
  <img class="mb-4" src="img/icon.jpeg" alt="" width="70%" height="70%">
  <h1 class="h3 mb-3 font-weight-normal">Iniciar sesión</h1>
  <label for="inputEmail" class="sr-only">Correo electrónico</label>
  <input type="email" name="correo"  class="form-control" placeholder="Correo Electronico" required autofocus>
  <label for="inputPassword" name="contrasena"class="sr-only">Contraseña</label>
  <input type="password" name="contrasena" class="form-control" placeholder="Contraseña" required>
  <div class="checkbox mb-3">
    <label>
      <input type="checkbox" value="remember-me"> Recordarme
    </label>
  </div>
  <button class="btn btn-lg btn-primary btn-block" type="submit">Ingresar</button>
  <p class="mt-5 mb-3 text-muted">&copy; Cyberboys</p>
</form>
  <?php
  //Capturando las variables de formulario inicio de sesion
  include_once 'conexion.php';
  if ($_POST){
  $correo=$_POST['correo'];
  $contrasena=$_POST['contrasena'];
  $sql_consultar_usu= "SELECT * FROM tbl_registroprestador WHERE correo='$correo' and contrasena='$contrasena'";

  $consultar_usu=$pdo->prepare($sql_consultar_usu);
  $consulta_editar->execute();
  $resultado_usu=$consultar_usu->fetchAll();
  var_dump($resultado_usu);
  foreach ($resultado_usu as $datos) {
    if ($datos['correo']==$correo and $datos['contrasena']==$contrasena) {
    header('location:perfil.php');
    } else {
      echo "Correo o contraseña incorrecta.";
    }
  }     
}
  ?>
  
</body>
</html>
