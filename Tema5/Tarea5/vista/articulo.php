    <?php 
    if (!defined('CON_CONTROLADOR')) {
        die("Acceso prohibido");
    }
    ?>
    <h1>Catalogo</h1>
    <ul>
        <?php
         if(!empty($articulos)){
            foreach( $articulos as $articulo){
                echo "<li>ID: ".$articulo["id"]." Nombre: ".$articulo["nombre"]." Precio: ".$articulo["precio"]."</li>";
            }
         }else{
            echo "No hay articulos";
         }
         
        ?>
    </ul>
    <h2>Buscar articulo</h2>
    <form action="?action=id" method="post">
        <label>ID:</label><br>
        <input type="text" name="id" required><br><br>
        <input type="submit" value="Buscar articulo">
    </form>
    <br>
    <?php
        $action=$_GET["action"] ?? "list";
        if(!empty($articulo_buscado)){
            echo "<li>ID: ".$articulo_buscado["id"]." Nombre: ".$articulo_buscado["nombre"]." Precio: ".$articulo_buscado["precio"]."</li>";
        }else if(empty($articulo_buscado) && $action=="id"){
            echo "Articulo no encontrado";
        }
        
    ?>
    <br><br>
   
    

   
