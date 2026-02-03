<?php
require_once("../BD/dabase.php");
class Libros{
    private $conn;
   public function __construct(){
    $database=new dataBase();
    $this->conn=$database->conect();
   }
   public function consultarAutores($id_autor){
        if(empty($id_autor)||$id_autor==""){
            $query="SELECT * FROM autor";
            $result=$this->conn->query($query);
            $autores=[];
            while($fila=$result->fetch_assoc()){
                $autores[]=(object) $fila;
            }
            
            return $autores;
        }else{
            $stmt=$this->conn->prepare("SELECT * FROM autor WHERE id=?");
            $stmt->bind_param("i",$id_autor);
            $stmt->execute();
            if(!$stmt){
                return null;
            }
            $autor=$stmt->get_result();
            $autor=$autor->fetch_object();
            return $autor;
        }
   }
   public function consultarLibros($id_autor){
        if(empty($id_autor)){
            
            $query="SELECT libro.*,  autor.apellidos as nombre_autor FROM libro JOIN autor ON libro.id_autor = autor.id";
            $result=$this->conn->query($query);
            $libros=[];
            while($fila=$result->fetch_assoc()){
                $libros[]=(object) $fila;
            }
            
            return $libros;
        }else{
            $stmt=$this->conn->prepare("SELECT libro.*, autor.apellidos as nombre_autor FROM libro JOIN autor ON libro.id_autor = autor.id WHERE libro.id_autor = ?");
            $stmt->bind_param("i",$id_autor);
            $stmt->execute();
            if(!$stmt){
                return null;
            }
            $result=$stmt->get_result();
            $libros=[];
            while($fila=$result->fetch_object()){
                $libros[]=$fila;
            }
            echo $libros[0]->nombre_autor;
            return $libros;
        }
   }
   public function consultarDaTosLibro($id_libro){
        if(!empty($id_libro)){
            $stmt=$this->conn->prepare("SELECT libro.*, autor.apellidos as nombre_autor FROM libro JOIN autor ON libro.id_autor = autor.id WHERE libro.id = ?");
            $stmt->bind_param("i",$id_libro);
            $stmt->execute();
            if(!$stmt){
                return null;
            }
            $result=$stmt->get_result();
            $libro=$result->fetch_object();
            return $libro;
        }
        return null;
   }
   public function buscarLibro($patron){
        if(!empty($patron)){
            $patron=$patron."%";
            $stmt=$this->conn->prepare("SELECT * FROM libro WHERE titulo=?");
            $stmt->bind_param("s",$patron);
            $stmt->execute();
            if(!$stmt){
                return null;
            }
            $result=$stmt->get_result();
            $resultados=[];
            while($row=$result->fetch_object()){
                $resultados[]=$row;
            }
            return $resultados;
        }
   }    
}
?>