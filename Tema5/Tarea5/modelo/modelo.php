<?php
if (!defined('CON_CONTROLADOR')) {
    die("Acceso prohibido");
}
    class articuloModelo{
        private $articulos;
        private $sugerencias;
        private $usuarios;

        public function __construct(){
           $this->articulos=[
                            ["id"=>1,"nombre"=>"Champu","precio"=>3.50],
                            ["id"=>2,"nombre"=>"Colonia","precio"=>1.50]
           ];
           $this->sugerencias=[
                                ["id_articulo"=>1,"mensaje"=>"No cumple su función"],
                                ["id_articulo"=>2,"mensaje"=>"No me gusta su olor"]
                                ];
            $this->usuarios=[
                            ["id"=>1,"nombre"=>"Alejandro","pass"=>"1234"],
                            ["id"=>2,"nombre"=>"Angela","pass"=>"4321"]
                            ];
        }
        /**
         * Envia todos los articulos al controller
         * @return array $this->articulos - Devuelve el array con todos los articulos
         */
        public function articulosList(){
            return $this->articulos;
        }
        /**
         * Envia el articulo que tenga el id indicado
         * @param int $id - Id del producto que se quiere obtener
         * @return array $articulo - Articulo con el Id que se quiere obtener
         * @return array [] - Array vacio en caso de que no se pueda encontrar un articulo con el id indicado
         */
        public function getArticulo($id){
           
            foreach($this->articulos as $articulo){
                if($articulo["id"]==$id){
                    return $articulo;
                }
            }
            return [];
        }
        /**
         *  Envia todos los articulos al controller
         * @return array $this->sugerencias- Devuelve el array con todos las sugencias
         */
        public function sugerenciasList(){
            return $this->sugerencias;
        }
        /**
         * Añade un una sugerencia a la variable $sugerencias 
         * @param number $id_articulo - Id del articulo al cual se quiere hacer una sugerencia
         * @param string $mensaje - Sugerencia que al producto
         * @return bool true - En caso de que el proceso salga bien se devuelve true
         * @return bool false - En caso de no encontrar un articulo con ese id se devolvera false
         */
        public function addSugerencia($id_articulo,$mensaje){
            foreach($this->articulos as $articulo){
                if($articulo["id"]==$id_articulo){
                    array_push($this->sugerencias,["id_articulo"=>$id_articulo,"mensaje"=>$mensaje]);
                    return true;
                }
            }
            echo "<script>alert('El articulo al cual se quiere hacer una sugerencia no existe')</script>";
            return false;
            
        }
        /**
         * Envia todos los usuarios al controller
         * @return array $this->usuarios- Devuelve el array con todos los usuarios
         */
        public function usuariosList(){
            return $this->usuarios;
        }
        /**
         * Añade un usuario a la variable $usuarios
         * @param string $nombre - Nombre del usuario
         * @param string $pass -  Contraseña del usuario
         */
        public function addUsuario($nombre,$pass){
            array_push($this->usuarios, ["id"=>count($this->usuarios)+1,"nombre"=>$nombre,"pass"=>$pass]);
        }
    }
?>