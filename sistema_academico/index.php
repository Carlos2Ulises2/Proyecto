<?php
    session_start();
    if(!empty($_SESSION['active'])) {
        header('Location: administrador/');
    } else if(!empty($_SESSION['activeP'])) {
        header('Location: profesor/');
    } 
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <title>INGRESO AL SISTEMA</title>
<style>
body {
    background-image: url("ruta/a/tu/school.jpg"); /* Reemplaza con la ruta de tu imagen */
    background-size: cover; /* Escala la imagen para cubrir el área */
    background-repeat: no-repeat; /* Evita que la imagen se repita */
    background-attachment: fixed; /* Mantiene la imagen fija si la página tiene scroll */
    height: 100vh; /* Asegura que el body ocupe todo el alto de la vista */
    margin: 0; /* Elimina los márgenes por defecto del body */
}
</style>

</head>
<body>
    <header class="main-header">

        <div class="main-cont">
            <div class="desc-header">
                <img src="images/school.jpg" alt="image school">
             	<p>U.E.N NUEVO HORIZONTE</p>
          </div>
       </div>   
	<div class="cont-header">
	                <h1>
                            <i class="ace-icon fa fa-book green"></i>
                            <span class="red">Sistema </span>
                            <span class="white" id="id-text2">Académico</span>
                            <i class="ace-icon fa fa-book green"></i>
                    </h1>
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Administrador</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profesor</a>
                    </li>
                    </ul>
                <div class="tab-content" id="myTabContent">
                      <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <form action="" onsubmit="return validar()">
                                <label for="usuario">Usuario</label>
                                <input type="text" name="usuario" id="usuario" placeholder="Nombre de usuario">
                                <label for="password">Contraseña</label>
                                <input type="password" name="pass" id="pass" placeholder="Contraseña">
                                <div id="messageUsuario"></div>
                                <button id="loginUsuario" type="button">INICIAR SESION</button>
                            </form>          
                      </div>
                      <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <form action="" onsubmit="return validar()">
                                <label for="usuario">Usuario</label>
                                <input type="text" name="usuarioProfesor" id="usuarioProfesor" placeholder="Nombre de usuario">
                                <label for="password">Contraseña</label>
                                <input type="password" name="passProfesor" id="passProfesor" placeholder="Contraseña">
                                <div id="messageProfesor"></div>
                                <button id="loginProfesor" type="button">INICIAR SESION</button>
                            </form>          
                       </div>
                </div>                    
        </div>
</header>

	<script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/login.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>