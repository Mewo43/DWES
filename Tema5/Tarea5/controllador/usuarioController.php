<?php
require_once("../modelo/modelo.php");
class UsuarioController{
    private $model;
    public function __construct(){
       $this->model=new articuloModelo();
    }
    /**
     * Devuelve un array con todos los usuarios usuando un metodo del modelo y lo envia a la vista con un array
     * 
     */
    public function usuariosList(){
        $usuarios=$this->model->usuariosList();
        require("../vista/registro.php");
    }
    /**
     * Añade un usuario utilizando el metodo del modelo addUsuario
     * @param string $nombre - Nombre del usuario
     * @param string $pass - Contraseña del usuario
     */
    public function addUsuarios($nombre,$pass){
        $this->model->addUsuario($nombre,$pass);
        $this->usuariosList();
    }
}
?>