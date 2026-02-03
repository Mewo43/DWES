<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
      if(!isset($_SESSION)){
        session_start();
      }
        if($_SESSION["rol"]=="administrador"){
            echo "<p>Hola Administrador</p>";
        }else{
            echo "<h1>Acceso denegado</h1>";
        }
    ?>
    <form action="" method="post">
            <input type="submit" name="borrar" value="Borrar">
    </form>
    <?php 
        if($_SERVER["REQUEST_METHOD"]){
            
            if(isset($_POST["borrar"])){
                session_destroy();
                setcookie("horario","",time()-86400);
                header("Location: ".$_SERVER["PHP_SELF"]);
            }
        }
    ?>
    
</body>
</html>