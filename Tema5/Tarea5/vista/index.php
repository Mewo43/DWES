<?php
    include("layout_header.html"); 
    define('CON_CONTROLADOR', true);
    require_once("../controllador/articuloController.php");
    require_once("../controllador/sugerenciasController.php");
    require_once("../controllador/usuarioController.php");
    $articulos=new articuloController();
    $usuarios=new UsuarioController();
    $sugerencias=new SugerenciasController();
    $action=$_GET["action"] ?? "list";
    if($action=="id"){
        $articulos->getArticulo($_POST["id"]);
        $usuarios->usuariosList();
        $sugerencias->sugerenciasList();
    }else if($action=="registro"){
        $articulos->articulosList();
        $usuarios->addUsuarios($_POST["nombre"],$_POST["pass"]);
        $sugerencias->sugerenciasList();
    }else if($action=="sugerencias"){
        $articulos->articulosList();
        $usuarios->usuariosList();
         $sugerencias->addSugerencia($_POST["id_articulo"],$_POST["sugerencia"]);
       
    }else{
        $articulos->articulosList();
        $usuarios->usuariosList();
        $sugerencias->sugerenciasList();
    }
    include("layout_footer.html");
   
?>