<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    session_start();
    if(!isset($_SESSION["nombre"])){
        header("Location: login.php");
    }else{
       
            ?>
            <form action="" method="post">
        <label>Nombre</label><br>
            <input type="text" name="nombre" required><br>
            <label>Contraseña</label><br>
            <input type="password" name="pass" required><br><br>
            <input type="submit" name="log" value="Log in">
        </form><?php 
        
       

    }
    ?>
     
    <?php
    if($_SERVER["REQUEST_METHOD"]){
        if(isset($_POST["log"])){
            if($_SESSION["nombre"]==$_POST["nombre"]&&password_verify($_POST["pass"],$_SESSION["pass"])){
                setcookie("comfirmado",true,time()+8600);
                header("Location: sesion.php");
            }else{
                echo "Usuario o contraseña incorrecta";
            }
        }
       
    }
    ?>
    
    
</body>
</html>