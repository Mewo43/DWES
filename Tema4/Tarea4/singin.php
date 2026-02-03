<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    if(isset($_SESSION)){
        session_destroy();
    }
     session_start();
    if(!isset($_SESSION["nombre"])){
        ?>
        <form action="" method="post">
        <label>Nombre</label><br>
        <input type="text" name="nombre" required><br>
        <label>Contraseña</label><br>
        <input type="password" name="pass" required><br>
        <label>Rol</label><br>
        <select name="rol">
            <option value="usuario">Usuario</option>
            <option value="administrador">Admistrador</option>
        </select><br><br>
        <input type="submit" name="sing" value="Enviar">
    </form>
    <?php
    }else{
       
        if($_SESSION["rol"]=="usuario"){
            
            include("usuario.php");
        }else{
            include("admin.php");
        }
    }
   
         if($_SERVER["REQUEST_METHOD"]=="POST"){
            
            if(isset($_POST["sing"])){
                
                $_SESSION["nombre"]=$_POST["nombre"];
                $_SESSION["pass"]=$_POST["pass"];
                $_SESSION["rol"]=$_POST["rol"];
                header("Location: ".$_SERVER['PHP_SELF']);

            }
         }
    ?>
</body>
</html>