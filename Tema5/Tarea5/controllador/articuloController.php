<?php
require_once("../modelo/modelo.php");

class articuloController{
    private $model;
    public function __construct(){
       $this->model=new articuloModelo();
    }
    /**
     * Devuelve un array con todos los articulos usuando un metodo del modelo y lo envia a la vista con un array
     * 
     */
    public function  articulosList(){
         $articulos = $this->model->articulosList();
         require("../vista/articulo.php");
    }
    /**
     * Envia un articulo con el id indicado dentro de una variable a la vista utilizando el metodo del modelo getArticulo
     * @param int $id - Id del producto que se quiere obtener
     */
    public function getArticulo($id){
         $articulos = $this->model->articulosList();
        
        $articulo_buscado=$this->model->getArticulo($id);
      
        require("../vista/articulo.php");
    }
}
?>