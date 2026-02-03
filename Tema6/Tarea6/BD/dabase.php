<?php
class dataBase{
    private $host="localhost";
    private $user="root";
    private $pass="";
    private $db="biblioteca";
    public $conn;
    public function conect(){
        $this->conn=new mysqli($this->host,$this->user,$this->pass,$this->db);
        if($this->conn->connect_error){
            die("Error de conexión");
        }
        return $this->conn;
    }
}
?>