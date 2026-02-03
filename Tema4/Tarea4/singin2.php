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
    
   
         if($_SERVER["REQUEST_METHOD"]=="POST"){
           
            if(isset($_POST["sing"])){
                session_start();
                $_SESSION["nombre"]=$_POST["nombre"];
                $_SESSION["pass"]=password_hash($_POST["pass"],PASSWORD_DEFAULT);
                $_SESSION["rol"]=$_POST["rol"];
                header("Location: login.php");

            }
         }
    ?>
</body>
</html>