<?php
 if (!defined('CON_CONTROLADOR')) {
        die("Acceso prohibido");
    }
    echo "<h1>Usuarios</h1>";
         if(!empty($usuarios)){
            foreach($usuarios as $usuario){
                echo "<li>ID: ".$usuario["id"]." Nombre: ".$usuario["nombre"]." Contraseña: ".$usuario["pass"]."</li>";
            }
         }else{
            echo "No hay sugerencias";
         }
    
?>
<h2>Añadir usuario</h2>
    <form action="?action=registro" method="post">
        <label>Nombre</label><br>
        <input type="text" name="nombre" required><br>
        <label>Contraseña</label><br>
        <input type="password" name="pass"><br><br>
        <input type="submit" value="Añadir">
    </form>