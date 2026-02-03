<?php
require_once("../controller/librosController.php");
$controller=new librosController();
$action=$_GET["action"] ?? "list";
if($action=="buscar"){
    $texto = $_POST["texto"] ?? "";
    
   
    header('Content-Type: application/json');
    $controller->buscarLibro($texto); 
    
 
}else{
    
    $controller->mostrar();
}
?>