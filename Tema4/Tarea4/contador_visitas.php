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
        
        if(!isset($_SESSION["visitas"])){
           
            $_SESSION["visitas"]=1;
        }else{
            $_SESSION["visitas"]++;
        }
        echo "Has visitado la pagina ".$_SESSION["visitas"]." veces";

        
    ?>
</body>
</html>