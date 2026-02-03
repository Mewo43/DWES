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
        header("Location: singin2.php");
    }else{
        ?>
        <form action="" method="post">
            <label>Telefono</label><br>
            <input type="number"  name="telefono" required><br>
            <label>Correo</label><br>
            <input type="email" name="correo" required><br>
            <input type="submit" name="grabar" value="Grabar">
           
        </form>
        
        <form action="" method="post">
            <input type="submit" name="borrar" value="Borrar">
        </form>
        <form action="" method="post">
            <br>
            <label>Horario</label><br>
            <select name="horario">
                <option value="maniana">Mañana</option>
                <option value="tarde">Tarde</option>
                <option value="noche">Noche</option>
            </select><br><br>
            <input type="submit" name="poner_horario" value="Poner horario">
        </form>

        <?php
        echo "Nombre: ".$_SESSION["nombre"]."<br> Contraseña: ".$_SESSION["pass"]." <br> Rol: ".$_SESSION["rol"];
        if(isset($_SESSION["telefono"])&&isset($_SESSION["correo"])){
            echo "<br>Correo: ".$_SESSION["correo"];
            echo "<br>Telefono: ".$_SESSION["telefono"];
        }else{
            echo "<br>Correo: ";
            echo "<br>Telefono: ";
        }
        if(isset($_COOKIE["horario"])){
            echo "<br>Horario: ".$_COOKIE["horario"];
        }else{
            echo "<br>Horario: ";
        }
    }
    if($_SERVER["REQUEST_METHOD"]){
        if(isset($_POST["grabar"])){
            $_SESSION["correo"]=$_POST["correo"];
            $_SESSION["telefono"]=$_POST["telefono"];
            header("Location: ".$_SERVER["PHP_SELF"]);
        }
        if(isset($_POST["poner_horario"])){
            setcookie("horario",$_POST["horario"],time()+86400);
            header("Location: ".$_SERVER["PHP_SELF"]);
        }
        if(isset($_POST["borrar"])){
            session_destroy();
            setcookie("horario","",time()-86400);
            header("Location: ".$_SERVER["PHP_SELF"]);
        }
    }
   ?>
</body>
</html>