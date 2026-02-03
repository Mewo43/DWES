<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        if(isset($_COOKIE["tema"])){
            if($_COOKIE["tema"]=="oscuro"){
                ?>
                <style>
                    *{
                        background-color: black;
                        color: white;
                    }
                </style>
                <?php
            }
           
        }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label>Tema</label><br>
        <select name="tema">
            <option value="claro">Claro</option>
            <option value="oscuro">Oscuro</option>
        </select><br><br>
        <input type="submit" name="preferencia" value="Enviar">
    </form>
    <?php 
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            
            if(isset($_POST["preferencia"])){
                
                setcookie("tema",$_POST["tema"],time()+604800);
                header("Location: ".$_SERVER['PHP_SELF']);
            }
        }
    ?>
</body>
</html>