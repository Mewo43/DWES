<?php
require_once("../controller/librosController.php");
$controller=new librosController();
$action=$_GET["action"] ?? "list";
if($action=="libros_autor"){

}else{
    $controller->mostrar();
}
?>