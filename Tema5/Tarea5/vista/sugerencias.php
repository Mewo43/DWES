<?php
 if (!defined('CON_CONTROLADOR')) {
        die("Acceso prohibido");
    }
    echo "<h1>Sugerencias</h1>";
            
            if(!empty($sugerencias)){
                foreach($sugerencias as $sugerencia){
                  
                    echo "<li>ID articulo: ".$sugerencia["id_articulo"]." <br>Mensaje:<br> ".$sugerencia["mensaje"]."</li>";            
                }
            }else{
                echo "No hay sugerencias";
            }
    
?>
 <h2>Poner sugerencia</h2>
    <form action="?action=sugerencias" method="post">
        <label>ID del articulo</label><br>
        <input type="text" name="id_articulo" required><br>
        <label>Sugerencia</label><br>
        <textarea  name="sugerencia" rows="4" cols="50" required></textarea><br><br>
        <input type="submit" value="Poner sugerencia">
    </form>
    <br><br>
 