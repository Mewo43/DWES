<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="../../jquery-3.7.1.min.js"></script>
</head>
<body>
   <form id="buscador">
        <label>Buscador</label><br>
        <input type="text" name="texto" id="texto"><br><br>
        <input type="submit" name="buscar" id="buscar" value="Buscar">
   </form>
   <ul id="Libros"></ul>
  <script>
    $(document).ready(function(){
        $("#texto").keydown(function(event){
           
            let caracteres=/^[A-Za-z\s]$/;
            let teclasPermitidas = [
        "Backspace", "Delete", "Tab",
        "ArrowLeft", "ArrowRight"
    ];
            if(!caracteres.test(event.key)&&!teclasPermitidas.includes(event.key)){
                event.preventDefault();
            }
        });
        $("#buscador").submit(function(event){
            event.preventDefault();
           
            let texto = $("#texto").val().trim();
            if(texto === "") return;
            $.ajax({
                url:"index.php?action=buscar",
                type:"POST",
                data:{"texto":texto},
                dataType:"json",
                success:function(data){
                    $("#Libros").empty();

                    if(data.length === 0){
                        $("#Libros").append("<li>No se encontraron libros</li>");
                    } else {
                        for(let i=0;i<data.length;i++)
                            $("#Libros").append("<li>" + data[i].titulo  + "</li>");
                       
                    }
                    
                },
                error:function(){
                    alert("Error en la conexión")
                }

            });
        });
    });
  </script>
  
</body>
</html>