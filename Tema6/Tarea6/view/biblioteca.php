<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Lista de autores</h3>
    <?php
    if(!empty($l_autores)){?>
       
        <table border="1">
            <tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Nacionalidad</th></tr>
            <?php
            foreach($l_autores as $a){
                echo "<tr><td>".$a->id."</td><td>".$a->nombre."</td><td>".$a->apellidos."</td><td>".$a->nacionalidad."</td><tr>";
            }
           
        echo "</table>";
        
    }else{
        echo "No hay ningun autor en la base de datos";
    }
    ?>
     <h3>Lista de libros</h3>
    <?php
    if(!empty($l_libros)){?>
       
        <table border="1">
            <tr><th>ID</th><th>Titulo</th><th>Fecha de publicación</th><th>Autor</th></tr>
            <?php
            foreach($l_libros as $l){
                echo "<tr>
                <td>".$l->id."</td>
                <td>".$l->titulo."</td>
                <td>".$l->f_publicacion."</td>
                <td>".$l->nombre_autor."</td>
              </tr>";
        
            }
           
        echo "</table>";
        
    }else{
        echo "No hay ningun autor en la base de datos";
    }
    ?>
    <form action="libros_autor" method="post"></form>
</body>
</html>