<?php
    require_once("../model/librosModel.php");
    class librosController{
        private $model;
        public function __construct(){
           $this->model=new Libros();
        }
        public function consultarAutores($id_autor){
            $autor=$this->model->consultarAutores($id_autor);
            $this->mostrar();
        } 
        public function consultarLibros($id_autor){
            $libros_autor=$this->model->consultarLibros($id_autor);
            $this->mostrar();
        }
        public function consultarDaTosLibro($id_libro){
            $libro=$this->model->consultarDaTosLibro($id_libro);
            $this->mostrar();
        }
        public function mostrar(){
            $l_autores=$this->model->consultarAutores("");
            $l_libros=$this->model->consultarLibros("");
            require("../view/biblioteca.php");
        }
    }
?>