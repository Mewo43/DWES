<?php
require_once("../modelo/modelo.php");
class SugerenciasController{
    private $model;
    public function __construct(){
       $this->model=new articuloModelo();
    }
    /**
     * Devuelve un array con todos las sugerencias usuando un metodo del modelo y lo envia a la vista con un array
     */
    public function sugerenciasList(){
         $sugerencias=$this->model->sugerenciasList();
          require("../vista/sugerencias.php");
    }
    /**
     * Añade una sugerencia usando el metodo del modelo addSugerencia
     * @param int $id_articulo - Id del articulo al cual se quiere hacer una sugerencia
     * @param string $mensaje - Sugerencia que al producto
     */
    public function addSugerencia($id_articulo,$mensaje){
        $this->model->addSugerencia($id_articulo,$mensaje);
        $this->sugerenciasList();
    }
}
?>